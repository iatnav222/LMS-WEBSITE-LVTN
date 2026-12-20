<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /**
     * SCR-STU-10: Hồ sơ Cá nhân, Lịch sử Đơn hàng & Kho Chứng chỉ
     */
    public function index(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập để xem hồ sơ cá nhân.');
        }

        $user = auth()->user();
        $tab = $request->query('tab', 'profile');

        $orders = Order::with(['items.course', 'coupon'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $certificates = Certificate::with('course.instructor')
            ->where('user_id', $user->id)
            ->latest('issued_at')
            ->get();

        return view('student.profile', compact('user', 'tab', 'orders', 'certificates'));
    }

    /**
     * Cập nhật Họ tên & Ảnh đại diện
     */
    public function updateProfile(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'avatar_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'name.required' => 'Vui lòng nhập họ và tên.',
            'avatar_file.image' => 'Tệp tải lên phải là hình ảnh hợp lệ.',
            'avatar_file.max' => 'Ảnh đại diện không được vượt quá 2MB.',
        ]);

        $data = ['name' => $validated['name']];

        if ($request->hasFile('avatar_file')) {
            $path = $request->file('avatar_file')->store('avatars', 'public');
            $data['avatar'] = '/storage/' . $path;
        }

        $user->update($data);

        return back()->with('success', 'Đã cập nhật thông tin hồ sơ thành công.');
    }

    /**
     * Đổi mật khẩu tài khoản
     */
    public function updatePassword(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        $validated = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'current_password.required' => 'Vui lòng nhập mật khẩu hiện tại.',
            'password.min' => 'Mật khẩu mới phải chứa ít nhất 6 ký tự.',
            'password.confirmed' => 'Mật khẩu xác nhận không khớp.',
        ]);

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Mật khẩu hiện tại không chính xác.']);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Đã đổi mật khẩu thành công.');
    }
}
