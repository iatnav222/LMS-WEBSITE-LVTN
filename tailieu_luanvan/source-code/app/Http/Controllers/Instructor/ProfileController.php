<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\InstructorProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    use HasThemedViews;

    protected function getInstructor(): User
    {
        return auth()->user() ?? User::where('role', 'instructor')->firstOrFail();
    }

    /**
     * Hiển thị trang Hồ sơ chuyên môn & Cài đặt tài khoản Giảng viên
     */
    public function index()
    {
        $instructor = $this->getInstructor();
        $profile = InstructorProfile::firstOrCreate(
            ['user_id' => $instructor->id],
            ['wallet_balance' => 0.00]
        );

        return $this->themeView('profile.index', compact('instructor', 'profile'));
    }

    /**
     * Cập nhật thông tin cá nhân & hồ sơ giảng dạy (headline, bio, avatar)
     */
    public function update(Request $request)
    {
        $instructor = $this->getInstructor();
        $profile = InstructorProfile::firstOrCreate(
            ['user_id' => $instructor->id],
            ['wallet_balance' => 0.00]
        );

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'headline' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:2000',
            'avatar_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'name.required' => 'Vui lòng nhập họ và tên giảng viên.',
            'avatar_file.image' => 'Tệp ảnh đại diện không hợp lệ.',
            'avatar_file.max' => 'Ảnh đại diện tối đa 2MB.',
        ]);

        $userData = ['name' => $validated['name']];
        if ($request->hasFile('avatar_file')) {
            $path = $request->file('avatar_file')->store('avatars', 'public');
            $userData['avatar'] = '/storage/' . $path;
        }

        $instructor->update($userData);
        $profile->update([
            'headline' => $validated['headline'] ?? null,
            'bio' => $validated['bio'] ?? null,
        ]);

        return back()->with('success', 'Đã cập nhật hồ sơ giảng viên thành công!');
    }

    /**
     * Đổi mật khẩu tài khoản Giảng viên
     */
    public function updatePassword(Request $request)
    {
        $instructor = $this->getInstructor();

        $validated = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'current_password.required' => 'Vui lòng nhập mật khẩu hiện tại.',
            'password.min' => 'Mật khẩu mới phải chứa ít nhất 6 ký tự.',
            'password.confirmed' => 'Mật khẩu xác nhận không khớp.',
        ]);

        if (!Hash::check($validated['current_password'], $instructor->password)) {
            return back()->withErrors(['current_password' => 'Mật khẩu hiện tại không chính xác.']);
        }

        $instructor->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Đã đổi mật khẩu tài khoản thành công.');
    }
}
