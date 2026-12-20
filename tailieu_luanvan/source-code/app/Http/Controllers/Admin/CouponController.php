<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    /**
     * SCR-ADM-04: Quản lý Mã giảm giá (Coupons)
     */
    public function index(Request $request)
    {
        $filter = $request->query('filter', 'all');

        $query = Coupon::withCount('orders');

        if ($filter === 'active') {
            $query->whereColumn('used_count', '<', 'max_uses')
                  ->where(function ($q) {
                      $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
                  });
        } elseif ($filter === 'inactive') {
            $query->where(function ($q) {
                $q->whereColumn('used_count', '>=', 'max_uses')
                  ->orWhere(function ($eq) {
                      $eq->whereNotNull('expires_at')->where('expires_at', '<=', now());
                  });
            });
        }

        $coupons = $query->latest('id')->paginate(10)->withQueryString();

        $totalCount = Coupon::count();
        $activeCount = Coupon::whereColumn('used_count', '<', 'max_uses')
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })->count();

        return view('admin.coupons.index', compact('coupons', 'filter', 'totalCount', 'activeCount'));
    }

    /**
     * Tạo mã giảm giá mới
     */
    public function store(Request $request)
    {
        $request->merge(['code' => strtoupper(trim((string) $request->input('code')))]);

        $validated = $request->validate([
            'code' => 'required|string|max:50|alpha_dash|unique:coupons,code',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:1',
            'max_uses' => 'required|integer|min:1',
            'expires_at' => 'nullable|date',
        ], [
            'code.required' => 'Vui lòng nhập mã giảm giá.',
            'code.unique' => 'Mã giảm giá này đã tồn tại.',
            'code.alpha_dash' => 'Mã giảm giá chỉ được chứa chữ cái, số, dấu gạch ngang hoặc gạch dưới.',
            'discount_value.required' => 'Vui lòng nhập giá trị giảm.',
            'max_uses.min' => 'Giới hạn lượt sử dụng phải tối thiểu là 1.',
        ]);

        if ($validated['discount_type'] === 'percentage' && $validated['discount_value'] > 100) {
            return back()->withInput()->with('error', 'Giá trị giảm theo phần trăm (%) không được vượt quá 100%.');
        }

        Coupon::create([
            'code' => $validated['code'],
            'discount_type' => $validated['discount_type'],
            'discount_value' => $validated['discount_value'],
            'max_uses' => $validated['max_uses'],
            'used_count' => 0,
            'expires_at' => !empty($validated['expires_at']) ? $validated['expires_at'] : null,
        ]);

        return back()->with('success', "Đã tạo mã giảm giá \"{$validated['code']}\" thành công.");
    }

    /**
     * Cập nhật mã giảm giá
     */
    public function update(Request $request, Coupon $coupon)
    {
        $request->merge(['code' => strtoupper(trim((string) $request->input('code')))]);

        $validated = $request->validate([
            'code' => 'required|string|max:50|alpha_dash|unique:coupons,code,' . $coupon->id,
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:1',
            'max_uses' => 'required|integer|min:1',
            'expires_at' => 'nullable|date',
        ]);

        if ($validated['discount_type'] === 'percentage' && $validated['discount_value'] > 100) {
            return back()->withInput()->with('error', 'Giá trị giảm theo phần trăm (%) không được vượt quá 100%.');
        }

        $coupon->update([
            'code' => $validated['code'],
            'discount_type' => $validated['discount_type'],
            'discount_value' => $validated['discount_value'],
            'max_uses' => $validated['max_uses'],
            'expires_at' => !empty($validated['expires_at']) ? $validated['expires_at'] : null,
        ]);

        return back()->with('success', "Đã cập nhật mã giảm giá \"{$coupon->code}\" thành công.");
    }

    /**
     * Xóa mã giảm giá
     */
    public function destroy(Coupon $coupon)
    {
        $code = $coupon->code;
        $coupon->delete();

        return back()->with('success', "Đã xóa mã giảm giá \"{$code}\" thành công.");
    }
}
