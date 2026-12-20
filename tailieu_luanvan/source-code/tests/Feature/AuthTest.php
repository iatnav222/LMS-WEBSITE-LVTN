<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\InstructorProfile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthTest extends TestCase
{
    /**
     * Test Auth views render properly.
     */
    public function test_auth_pages_render_successfully(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Đăng nhập');

        $response = $this->get('/register/student');
        $response->assertStatus(200);
        $response->assertSee('Học viên');

        $response = $this->get('/register/instructor');
        $response->assertStatus(200);
        $response->assertSee('Giảng viên');
    }

    /**
     * Test Student Registration creates student user.
     */
    public function test_student_registration(): void
    {
        $email = 'test_student_' . uniqid() . '@example.com';

        $response = $this->post('/register/student', [
            'name' => 'Nguyễn Văn Học Viên',
            'email' => $email,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/');

        $this->assertDatabaseHas('users', [
            'email' => $email,
            'role' => 'student',
            'status' => 'active',
        ]);
    }

    /**
     * Test Instructor Registration creates instructor user and profile.
     */
    public function test_instructor_registration(): void
    {
        $email = 'test_instructor_' . uniqid() . '@example.com';

        $response = $this->post('/register/instructor', [
            'name' => 'TS. Trần Đại Nghĩa',
            'email' => $email,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/instructor');

        $user = User::where('email', $email)->first();
        $this->assertNotNull($user);
        $this->assertEquals('instructor', $user->role);

        $this->assertDatabaseHas('instructor_profiles', [
            'user_id' => $user->id,
            'wallet_balance' => 0.00,
        ]);
    }

    /**
     * Test Login with existing instructor credentials.
     */
    public function test_login_flow(): void
    {
        // 1. Invalid login
        $response = $this->post('/login', [
            'email' => 'giangvien@edumaster.vn',
            'password' => 'wrongpassword',
        ]);
        $response->assertSessionHasErrors('email');

        // 2. Valid login with demo instructor (password is password123)
        $response = $this->post('/login', [
            'email' => 'giangvien@edumaster.vn',
            'password' => 'password123',
        ]);
        $response->assertRedirect('/instructor');

        // 3. Logout
        $response = $this->get('/logout');
        $response->assertRedirect('/login');
        $this->assertFalse(Auth::check());
    }
}
