<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * SCR-ADM-07: Quản trị Người dùng & Phân quyền
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $role = $request->query('role', 'all');
        $status = $request->query('status', 'all');

        $query = User::with('instructorProfile')
            ->withCount(['courses', 'enrollments', 'orders']);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if (in_array($role, ['student', 'instructor', 'admin'])) {
            $query->where('role', $role);
        }

        if (in_array($status, ['active', 'banned'])) {
            $query->where('status', $status);
        }

        $users = $query->latest()->paginate(12)->withQueryString();

        $counts = [
            'all' => User::count(),
            'student' => User::where('role', 'student')->count(),
            'instructor' => User::where('role', 'instructor')->count(),
            'admin' => User::where('role', 'admin')->count(),
        ];

        return view('admin.users.index', compact('users', 'search', 'role', 'status', 'counts'));
    }

    /**
     * Khóa hoặc Mở khóa tài khoản người dùng (active <-> banned)
     */
    public function toggleStatus(User $user)
    {
        $currentAdmin = auth()->user();

        if ($currentAdmin && $currentAdmin->id === $user->id) {
            return back()->with('error', 'Bạn không thể tự khóa tài khoản Quản trị viên đang đăng nhập.');
        }

        if ($user->isAdmin() && $user->status === 'active') {
            $activeAdminCount = User::where('role', 'admin')->where('status', 'active')->count();
            if ($activeAdminCount <= 1) {
                return back()->with('error', 'Hệ thống phải duy trì ít nhất 1 tài khoản Quản trị viên đang hoạt động.');
            }
        }

        $newStatus = $user->status === 'active' ? 'banned' : 'active';
        $user->update(['status' => $newStatus]);

        $actionText = $newStatus === 'banned' ? 'đã bị khóa' : 'đã được mở khóa';

        return back()->with('success', "Tài khoản \"{$user->name}\" ({$user->email}) {$actionText}.");
    }
}
