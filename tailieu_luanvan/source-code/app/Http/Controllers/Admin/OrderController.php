<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * SCR-ADM-05: Quản trị Đơn hàng & Đối soát Giao dịch
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status', 'all');
        $method = $request->query('method', 'all');

        $query = Order::with(['user', 'coupon', 'items.course.instructor']);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                  ->orWhere('transaction_id', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        if (in_array($status, ['pending', 'completed', 'failed', 'refunded'])) {
            $query->where('payment_status', $status);
        }

        if (in_array($method, ['vnpay', 'free'])) {
            $query->where('payment_method', $method);
        }

        $orders = $query->latest()->paginate(12)->withQueryString();

        $totalOrders = Order::count();
        $completedOrders = Order::where('payment_status', 'completed')->count();
        $totalCollected = (float) Order::where('payment_status', 'completed')->sum('final_amount');

        return view('admin.orders.index', compact(
            'orders',
            'search',
            'status',
            'method',
            'totalOrders',
            'completedOrders',
            'totalCollected'
        ));
    }
}
