<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\Course;
use App\Models\InstructorPayout;
use App\Models\InstructorProfile;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminTest extends TestCase
{
    /**
     * Test all 7 Admin Portal modules render with HTTP 200.
     */
    public function test_admin_pages_return_successful_response(): void
    {
        $admin = User::where('role', 'admin')->first();
        if ($admin) {
            $this->actingAs($admin);
        }

        $course = Course::first();

        $urls = [
            '/admin',
            '/admin/courses',
            '/admin/courses?status=all',
            '/admin/categories',
            '/admin/coupons',
            '/admin/orders',
            '/admin/payouts',
            '/admin/users',
        ];

        if ($course) {
            $urls[] = '/admin/courses/' . $course->id;
            $urls[] = '/admin/courses/' . $course->id . '/preview';
        }

        foreach ($urls as $url) {
            $response = $this->get($url);
            $response->assertStatus(200);
        }
    }

    /**
     * Test Admin Login redirects directly to /admin dashboard.
     */
    public function test_admin_login_redirects_to_admin_dashboard(): void
    {
        $response = $this->post('/login', [
            'email' => 'admin@edumaster.vn',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/admin');
    }

    /**
     * Test Admin Course Moderation (Approve & Reject with reason).
     */
    public function test_admin_course_moderation_flow(): void
    {
        $instructor = User::where('role', 'instructor')->firstOrFail();
        $category = Category::firstOrFail();

        $tempCourse = Course::create([
            'instructor_id' => $instructor->id,
            'category_id' => $category->id,
            'title' => 'Temp Moderation Course ' . uniqid(),
            'slug' => 'temp-moderation-' . uniqid(),
            'price' => 299000,
            'original_price' => 599000,
            'level' => 'beginner',
            'status' => 'pending',
        ]);

        try {
            // 1. Reject without reason fails validation
            $res = $this->post('/admin/courses/' . $tempCourse->id . '/reject', [
                'rejection_reason' => '',
            ]);
            $res->assertSessionHasErrors('rejection_reason');

            // 2. Reject with valid reason updates status & reason
            $res = $this->post('/admin/courses/' . $tempCourse->id . '/reject', [
                'rejection_reason' => 'Chất lượng video bài 1 chưa rõ nét, vui lòng quay lại.',
            ]);
            $res->assertRedirect('/admin/courses/' . $tempCourse->id);
            $tempCourse->refresh();
            $this->assertEquals('rejected', $tempCourse->status);
            $this->assertStringContainsString('Chất lượng video', $tempCourse->rejection_reason);

            // 3. Approve sets status to published & clears rejection_reason
            $res = $this->post('/admin/courses/' . $tempCourse->id . '/approve');
            $res->assertRedirect('/admin/courses/' . $tempCourse->id);
            $tempCourse->refresh();
            $this->assertEquals('published', $tempCourse->status);
            $this->assertNull($tempCourse->rejection_reason);
        } finally {
            $tempCourse->delete();
        }
    }

    /**
     * Test Admin Category & Coupon CRUD lifecycle.
     */
    public function test_admin_category_and_coupon_crud(): void
    {
        // Category create + delete
        $slug = 'cat-test-' . uniqid();
        $res = $this->post('/admin/categories', [
            'name' => 'Danh mục Test',
            'slug' => $slug,
            'icon' => 'code',
            'order' => 99,
        ]);
        $res->assertRedirect();
        $cat = Category::where('slug', $slug)->first();
        $this->assertNotNull($cat);

        $this->delete('/admin/categories/' . $cat->id)->assertRedirect();
        $this->assertDatabaseMissing('categories', ['id' => $cat->id]);

        // Coupon create + delete
        $code = 'TEST' . strtoupper(substr(uniqid(), -5));
        $res = $this->post('/admin/coupons', [
            'code' => strtolower($code),
            'discount_type' => 'percentage',
            'discount_value' => 15,
            'max_uses' => 25,
        ]);
        $res->assertRedirect();
        $coupon = Coupon::where('code', $code)->first();
        $this->assertNotNull($coupon);

        $this->delete('/admin/coupons/' . $coupon->id)->assertRedirect();
        $this->assertDatabaseMissing('coupons', ['id' => $coupon->id]);
    }

    /**
     * Test Admin Payout Rejection refunds instructor wallet_balance atomically.
     */
    public function test_admin_payout_reject_refunds_wallet(): void
    {
        $instructor = User::where('role', 'instructor')->firstOrFail();
        $profile = InstructorProfile::where('user_id', $instructor->id)->firstOrFail();
        $originalBalance = (float) $profile->wallet_balance;

        $payout = InstructorPayout::create([
            'instructor_id' => $instructor->id,
            'amount' => 500000.00,
            'status' => 'pending',
            'note' => 'Test payout refund',
        ]);

        try {
            $res = $this->post('/admin/payouts/' . $payout->id . '/reject', [
                'note' => 'Sai thông tin số tài khoản ngân hàng.',
            ]);
            $res->assertRedirect();

            $payout->refresh();
            $profile->refresh();

            $this->assertEquals('rejected', $payout->status);
            $this->assertEquals($originalBalance + 500000.00, (float) $profile->wallet_balance);
        } finally {
            // Restore original wallet balance and clean up temp payout
            $profile->update(['wallet_balance' => $originalBalance]);
            $payout->delete();
        }
    }

    /**
     * Test Admin User status toggle (active <-> banned).
     */
    public function test_admin_user_toggle_status(): void
    {
        $tempUser = User::create([
            'name' => 'Temp Student Ban Test',
            'email' => 'temp_ban_' . uniqid() . '@example.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'status' => 'active',
        ]);

        try {
            $this->patch('/admin/users/' . $tempUser->id . '/toggle-status')->assertRedirect();
            $tempUser->refresh();
            $this->assertEquals('banned', $tempUser->status);

            $this->patch('/admin/users/' . $tempUser->id . '/toggle-status')->assertRedirect();
            $tempUser->refresh();
            $this->assertEquals('active', $tempUser->status);
        } finally {
            $tempUser->delete();
        }
    }
}
