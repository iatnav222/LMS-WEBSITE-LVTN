<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\InstructorProfile;

class AuthController extends Controller
{
    /**
     * Hiển thị Form Đăng nhập chung
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        return view('auth.login');
    }

    /**
     * Xử lý Đăng nhập
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required' => 'Vui lòng nhập địa chỉ email.',
            'email.email' => 'Email không đúng định dạng.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
        ]);

        $remember = $request->boolean('remember');

        // Kiểm tra xem tài khoản có bị khóa không
        $user = User::where('email', $credentials['email'])->first();
        if ($user && $user->status === 'banned') {
            return back()->withInput($request->only('email', 'remember'))
                ->with('error', 'Tài khoản của bạn đã bị khóa bởi Ban quản trị.');
        }

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            return $this->redirectBasedOnRole(Auth::user());
        }

        return back()->withInput($request->only('email', 'remember'))
            ->withErrors(['email' => 'Email hoặc mật khẩu không chính xác.']);
    }

    /**
     * Hiển thị Form 1: Đăng ký Học viên
     */
    public function showStudentRegisterForm()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        return view('auth.register_student');
    }

    /**
     * Xử lý Form 1: Đăng ký Học viên
     */
    public function registerStudent(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'name.required' => 'Vui lòng nhập họ và tên.',
            'email.required' => 'Vui lòng nhập địa chỉ email.',
            'email.email' => 'Email không đúng định dạng.',
            'email.unique' => 'Email này đã được sử dụng.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.min' => 'Mật khẩu phải chứa ít nhất 6 ký tự.',
            'password.confirmed' => 'Mật khẩu xác nhận không khớp.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'student',
            'status' => 'active',
            'avatar' => 'https://ui-avatars.com/api/?name=' . urlencode($validated['name']) . '&background=6366f1&color=fff',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', 'Chào mừng bạn đến với EduMaster LMS! Đăng ký tài khoản học viên thành công.');
    }

    /**
     * Hiển thị Form 2: Đăng ký Giảng viên Đối tác
     */
    public function showInstructorRegisterForm()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        return view('auth.register_instructor');
    }

    /**
     * Xử lý Form 2: Đăng ký Giảng viên Đối tác (Đã tinh gọn)
     */
    public function registerInstructor(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'name.required' => 'Vui lòng nhập họ và tên giảng viên.',
            'email.required' => 'Vui lòng nhập email đăng ký.',
            'email.email' => 'Email không đúng định dạng.',
            'email.unique' => 'Email này đã tồn tại trong hệ thống.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.min' => 'Mật khẩu phải từ 6 ký tự trở lên.',
            'password.confirmed' => 'Mật khẩu xác nhận không trùng khớp.',
        ]);

        DB::beginTransaction();
        try {
            // 1. Tạo User Giảng viên
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'instructor',
                'status' => 'active',
                'avatar' => 'https://ui-avatars.com/api/?name=' . urlencode($validated['name']) . '&background=4f46e5&color=fff',
            ]);

            // 2. Tạo Hồ sơ Giảng viên rỗng (Thông tin ngân hàng & chuyên môn cập nhật sau tại trang Ví/Hồ sơ)
            InstructorProfile::create([
                'user_id' => $user->id,
                'headline' => 'Giảng viên chuyên môn',
                'bio' => null,
                'wallet_balance' => 0.00,
                'bank_name' => null,
                'bank_account_number' => null,
                'bank_account_name' => null,
            ]);

            DB::commit();

            Auth::login($user);
            $request->session()->regenerate();

            return redirect()->route('instructor.dashboard')->with('success', 'Chào mừng bạn đến với EduMaster LMS! Đăng ký tài khoản Giảng viên thành công.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Có lỗi xảy ra trong quá trình đăng ký: ' . $e->getMessage());
        }
    }

    /**
     * Đăng xuất
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Bạn đã đăng xuất an toàn.');
    }

    /**
     * Điều hướng người dùng dựa theo Role
     */
    protected function redirectBasedOnRole(User $user)
    {
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isInstructor()) {
            return redirect()->route('instructor.dashboard');
        } else {
            return redirect()->route('home');
        }
    }
}
