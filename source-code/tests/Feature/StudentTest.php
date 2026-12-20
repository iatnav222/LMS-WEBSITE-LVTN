<?php

namespace Tests\Feature;

use App\Models\Certificate;
use App\Models\Coupon;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\InstructorProfile;
use App\Models\LessonNote;
use App\Models\Order;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StudentTest extends TestCase
{
    /**
     * Test all public Storefront & Certificate routes return 200.
     */
    public function test_public_storefront_pages_render_successfully(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('/courses')->assertStatus(200);
        $this->get('/cart')->assertStatus(200);
        $this->get('/verify-certificate')->assertStatus(200);

        $course = Course::where('status', 'published')->first();
        if ($course) {
            $this->get('/courses/' . $course->slug)->assertStatus(200);
        }

        $cert = Certificate::first();
        if ($cert) {
            $this->get('/verify-certificate?code=' . $cert->certificate_code)
                ->assertStatus(200)
                ->assertSee($cert->certificate_code);
            $this->get('/certificates/' . $cert->certificate_code)
                ->assertStatus(200)
                ->assertSee($cert->certificate_code);
        }
    }

    /**
     * Test authenticated Student pages (My Learning, Learning Room, Profile).
     */
    public function test_authenticated_student_pages_render_successfully(): void
    {
        $student = User::where('email', 'nam.le@gmail.com')->firstOrFail();
        $this->actingAs($student);

        $this->get('/my-learning')->assertStatus(200);
        $this->get('/profile')->assertStatus(200);
        $this->get('/profile?tab=orders')->assertStatus(200);
        $this->get('/profile?tab=certificates')->assertStatus(200);

        $enrollment = Enrollment::where('user_id', $student->id)->first();
        if ($enrollment) {
            $this->get('/learn/' . $enrollment->course_id)->assertStatus(200);
        }
    }

    /**
     * Test end-to-end Cart + Coupon + VNPAY Checkout credits 70% to instructor wallet & enrolls student.
     */
    public function test_cart_coupon_and_vnpay_checkout_flow(): void
    {
        $course = Course::where('status', 'published')->where('price', '>', 0)->firstOrFail();
        $instructorProfile = InstructorProfile::where('user_id', $course->instructor_id)->firstOrFail();
        $originalWallet = (float) $instructorProfile->wallet_balance;

        $coupon = Coupon::where('code', 'WELCOME20')->first();
        $originalCouponUsed = $coupon ? $coupon->used_count : 0;

        $tempStudent = User::create([
            'name' => 'Học Viên Test VNPAY',
            'email' => 'vnpay_test_' . uniqid() . '@example.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'status' => 'active',
        ]);

        $orderId = null;

        try {
            $this->actingAs($tempStudent);

            // 1. Add course to cart
            $this->post('/cart/add/' . $course->id)->assertRedirect();

            // 2. Apply WELCOME20 coupon if exists
            if ($coupon) {
                $this->post('/cart/coupon', ['code' => 'WELCOME20'])->assertRedirect();
            }

            // 3. Process checkout -> creates pending order & redirects to VNPAY sandbox
            $res = $this->post('/checkout');
            $res->assertRedirect();

            $order = Order::where('user_id', $tempStudent->id)->latest()->first();
            $this->assertNotNull($order);
            $orderId = $order->id;
            $this->assertEquals('vnpay', $order->payment_method);
            $this->assertEquals('pending', $order->payment_status);

            // 4. Open sandbox preview page
            $this->get('/payment/vnpay-sandbox/' . $order->id)->assertStatus(200);

            // 5. Simulate VNPAY success
            $this->post('/payment/vnpay-sandbox/' . $order->id . '/simulate', [
                'outcome' => 'success',
            ])->assertRedirect('/payment/result/' . $order->id);

            $order->refresh();
            $instructorProfile->refresh();

            $this->assertEquals('completed', $order->payment_status);
            $this->assertNotNull($order->transaction_id);

            // Verify enrollment created
            $this->assertDatabaseHas('enrollments', [
                'user_id' => $tempStudent->id,
                'course_id' => $course->id,
            ]);

            // Verify 70% revenue share added to instructor wallet
            $expectedShare = round((float) $order->final_amount * 0.70, 2);
            $this->assertEquals(round($originalWallet + $expectedShare, 2), round((float) $instructorProfile->wallet_balance, 2));

            // 6. Payment result page renders cleanly
            $this->get('/payment/result/' . $order->id)->assertStatus(200);
        } finally {
            // Restore original DB state cleanly
            $instructorProfile->update(['wallet_balance' => $originalWallet]);
            if ($coupon) {
                $coupon->update(['used_count' => $originalCouponUsed]);
            }
            if ($orderId) {
                Order::where('id', $orderId)->delete();
            }
            Enrollment::where('user_id', $tempStudent->id)->delete();
            $tempStudent->delete();
        }
    }

    /**
     * Test Student Note CRUD & Quiz Auto-Grading in Learning Room.
     */
    public function test_student_note_and_quiz_submission(): void
    {
        $student = User::where('email', 'nam.le@gmail.com')->firstOrFail();
        $enrollment = Enrollment::where('user_id', $student->id)->firstOrFail();
        $course = Course::with('chapters.lessons.quiz.questions.answers')->findOrFail($enrollment->course_id);
        $firstLesson = $course->chapters->first()->lessons->first();

        $this->actingAs($student);

        // 1. Add and delete a personal timestamp note
        $this->post("/learn/{$course->id}/lessons/{$firstLesson->id}/notes", [
            'content' => 'Ghi chú test tự động',
            'timestamp_minute' => 2,
            'timestamp_second_part' => 30,
        ])->assertRedirect();

        $note = LessonNote::where('user_id', $student->id)
            ->where('content', 'Ghi chú test tự động')
            ->first();
        $this->assertNotNull($note);
        $this->assertEquals(150, $note->timestamp_second);

        $this->delete("/learn/notes/{$note->id}")->assertRedirect();
        $this->assertDatabaseMissing('lesson_notes', ['id' => $note->id]);

        // 2. Submit a quiz with all correct answers -> passes automatically
        $quizLesson = $course->chapters->flatMap->lessons->firstWhere('type', 'quiz');
        if ($quizLesson && $quizLesson->quiz) {
            $quiz = $quizLesson->quiz;
            $answersPayload = [];
            foreach ($quiz->questions as $q) {
                $correct = $q->answers->firstWhere('is_correct', true);
                if ($correct) {
                    $answersPayload[$q->id] = $correct->id;
                }
            }

            $res = $this->post("/learn/{$course->id}/quizzes/{$quiz->id}/submit", [
                'answers' => $answersPayload,
            ]);
            $res->assertRedirect();
            $res->assertSessionHas('quiz_result');
            $this->assertTrue(session('quiz_result')['is_passed']);
            $this->assertEquals(100, session('quiz_result')['score']);
        }
    }
}
