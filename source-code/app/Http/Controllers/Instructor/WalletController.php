<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\InstructorPayout;
use App\Models\InstructorProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WalletController extends Controller
{
    use HasThemedViews;

    protected function getInstructor(): User
    {
        return auth()->user() ?? User::where('role', 'instructor')->firstOrFail();
    }

    /**
     * SCR-INS-06: Ví Doanh thu, Cấu hình Ngân hàng & Lập lệnh Rút tiền
     */
    public function index()
    {
        $instructor = $this->getInstructor();
        $profile = InstructorProfile::firstOrCreate(
            ['user_id' => $instructor->id],
            ['wallet_balance' => 0.00]
        );

        $payouts = InstructorPayout::where('instructor_id', $instructor->id)
            ->latest('created_at')
            ->paginate(10);

        $pendingAmount = (float) InstructorPayout::where('instructor_id', $instructor->id)
            ->where('status', 'pending')
            ->sum('amount');

        $approvedAmount = (float) InstructorPayout::where('instructor_id', $instructor->id)
            ->where('status', 'approved')
            ->sum('amount');

        return $this->themeView('wallet.index', compact(
            'instructor',
            'profile',
            'payouts',
            'pendingAmount',
            'approvedAmount'
        ));
    }

    /**
     * Cập nhật thông tin tài khoản ngân hàng thụ hưởng
     */
    public function updateBank(Request $request)
    {
        $instructor = $this->getInstructor();
        $profile = InstructorProfile::firstOrCreate(
            ['user_id' => $instructor->id],
            ['wallet_balance' => 0.00]
        );

        $validated = $request->validate([
            'bank_name' => 'required|string|max:100',
            'bank_account_number' => 'required|string|max:50',
            'bank_account_name' => 'required|string|max:100',
        ], [
            'bank_name.required' => 'Vui lòng nhập tên ngân hàng thụ hưởng.',
            'bank_account_number.required' => 'Vui lòng nhập số tài khoản ngân hàng.',
            'bank_account_name.required' => 'Vui lòng nhập tên chủ tài khoản.',
        ]);

        $profile->update([
            'bank_name' => $validated['bank_name'],
            'bank_account_number' => $validated['bank_account_number'],
            'bank_account_name' => mb_strtoupper($validated['bank_account_name'], 'UTF-8'),
        ]);

        return back()->with('success', 'Đã cập nhật thông tin tài khoản ngân hàng thành công!');
    }

    /**
     * Lập lệnh yêu cầu rút tiền (Payout Request - Bảo vệ bằng DB Transaction)
     */
    public function requestPayout(Request $request)
    {
        $instructor = $this->getInstructor();
        $profile = InstructorProfile::firstOrCreate(
            ['user_id' => $instructor->id],
            ['wallet_balance' => 0.00]
        );

        if (empty($profile->bank_name) || empty($profile->bank_account_number) || empty($profile->bank_account_name)) {
            return back()->with('error', 'Vui lòng cấu hình đầy đủ thông tin tài khoản ngân hàng thụ hưởng trước khi tạo yêu cầu rút tiền.');
        }

        $validated = $request->validate([
            'amount' => [
                'required',
                'numeric',
                'min:500000',
                'max:' . (float) $profile->wallet_balance,
            ],
            'note' => 'nullable|string|max:255',
        ], [
            'amount.min' => 'Số tiền rút tối thiểu là 500.000 đ.',
            'amount.max' => 'Số tiền yêu cầu rút vượt quá số dư khả dụng trong ví.',
        ]);

        try {
            DB::transaction(function () use ($instructor, $validated) {
                $lockedProfile = InstructorProfile::lockForUpdate()
                    ->where('user_id', $instructor->id)
                    ->firstOrFail();

                if ((float) $lockedProfile->wallet_balance < (float) $validated['amount']) {
                    throw new \RuntimeException('Số dư khả dụng trong ví không đủ để thực hiện giao dịch này.');
                }

                InstructorPayout::create([
                    'instructor_id' => $instructor->id,
                    'amount' => $validated['amount'],
                    'status' => 'pending',
                    'note' => !empty($validated['note']) ? $validated['note'] : 'Yêu cầu rút tiền từ ví giảng viên',
                ]);

                $lockedProfile->decrement('wallet_balance', $validated['amount']);
            });

            return back()->with('success', 'Yêu cầu rút ' . number_format($validated['amount'], 0, ',', '.') . ' đ đã được gửi tới Ban quản trị thành công!');
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
