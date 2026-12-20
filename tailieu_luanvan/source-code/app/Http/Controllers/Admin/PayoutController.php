<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InstructorPayout;
use App\Models\InstructorProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PayoutController extends Controller
{
    /**
     * SCR-ADM-06: Phê duyệt Yêu cầu Rút tiền Giảng viên
     */
    public function index(Request $request)
    {
        $counts = [
            'all' => InstructorPayout::count(),
            'pending' => InstructorPayout::where('status', 'pending')->count(),
            'approved' => InstructorPayout::where('status', 'approved')->count(),
            'rejected' => InstructorPayout::where('status', 'rejected')->count(),
        ];

        $status = $request->query('status');
        if ($status === null) {
            $status = $counts['pending'] > 0 ? 'pending' : 'all';
        }

        $query = InstructorPayout::with(['instructor.instructorProfile']);

        if (in_array($status, ['pending', 'approved', 'rejected'])) {
            $query->where('status', $status);
        }

        $payouts = $query->latest()->paginate(10)->withQueryString();

        $pendingAmount = (float) InstructorPayout::where('status', 'pending')->sum('amount');
        $approvedAmount = (float) InstructorPayout::where('status', 'approved')->sum('amount');

        return view('admin.payouts.index', compact(
            'payouts',
            'counts',
            'status',
            'pendingAmount',
            'approvedAmount'
        ));
    }

    /**
     * Phê duyệt chuyển khoản & tải lên ảnh biên lai ủy nhiệm chi
     */
    public function approve(Request $request, InstructorPayout $payout)
    {
        if ($payout->status !== 'pending') {
            return back()->with('error', 'Yêu cầu rút tiền này đã được xử lý trước đó.');
        }

        $validated = $request->validate([
            'receipt_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'note' => 'nullable|string|max:500',
        ], [
            'receipt_file.image' => 'Biên lai tải lên phải là tệp hình ảnh hợp lệ (JPG, PNG, WEBP).',
            'receipt_file.max' => 'Dung lượng ảnh biên lai tối đa là 3MB.',
        ]);

        $receiptPath = $payout->receipt_image;
        if ($request->hasFile('receipt_file')) {
            $stored = $request->file('receipt_file')->store('receipts', 'public');
            $receiptPath = '/storage/' . $stored;
        }

        $payout->update([
            'status' => 'approved',
            'receipt_image' => $receiptPath,
            'note' => !empty($validated['note']) ? $validated['note'] : 'Admin đã xác nhận chuyển khoản thành công.',
        ]);

        return back()->with('success', 'Đã xác nhận giải ngân #' . $payout->id . ' (' . number_format($payout->amount, 0, ',', '.') . ' đ) thành công!');
    }

    /**
     * Từ chối yêu cầu rút tiền & Tự động hoàn tiền về ví Giảng viên (DB Transaction)
     */
    public function reject(Request $request, InstructorPayout $payout)
    {
        $validated = $request->validate([
            'note' => 'required|string|min:5|max:500',
        ], [
            'note.required' => 'Vui lòng nhập lý do từ chối yêu cầu rút tiền.',
            'note.min' => 'Lý do từ chối cần tối thiểu 5 ký tự.',
        ]);

        try {
            DB::transaction(function () use ($payout, $validated) {
                $lockedPayout = InstructorPayout::lockForUpdate()->findOrFail($payout->id);

                if ($lockedPayout->status !== 'pending') {
                    throw new \RuntimeException('Yêu cầu rút tiền này đã được xử lý trước đó.');
                }

                $lockedPayout->update([
                    'status' => 'rejected',
                    'note' => $validated['note'],
                ]);

                // Hoàn tiền lại vào ví khả dụng của Giảng viên
                $profile = InstructorProfile::lockForUpdate()
                    ->where('user_id', $lockedPayout->instructor_id)
                    ->first();

                if ($profile) {
                    $profile->increment('wallet_balance', $lockedPayout->amount);
                }
            });

            return back()->with('success', 'Đã từ chối yêu cầu #' . $payout->id . ' và hoàn lại ' . number_format($payout->amount, 0, ',', '.') . ' đ vào ví Giảng viên.');
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
