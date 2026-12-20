<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\Course;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminDemoSeeder extends Seeder
{
    /**
     * Bổ sung dữ liệu mẫu cho Phân hệ Admin (Danh mục con, Coupons, Orders & OrderItems)
     * Thiết kế idempotent (updateOrCreate) — chạy lại nhiều lần không trùng lặp.
     */
    public function run(): void
    {
        // 1. Đảm bảo tài khoản Admin có mật khẩu chuẩn password123
        User::updateOrCreate(
            ['email' => 'admin@edumaster.vn'],
            [
                'name' => 'Quản trị viên Hệ thống',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        // 2. Bổ sung Danh mục con cho cây phân cấp Cha - Con (SCR-ADM-03)
        $webCat = Category::where('slug', 'lap-trinh-web')->first();
        $aiCat = Category::where('slug', 'tri-tue-nhan-tao')->first();

        if ($webCat) {
            Category::updateOrCreate(
                ['slug' => 'laravel-php'],
                ['parent_id' => $webCat->id, 'name' => 'Laravel & PHP', 'icon' => 'code', 'order' => 1]
            );
            Category::updateOrCreate(
                ['slug' => 'vuejs-frontend'],
                ['parent_id' => $webCat->id, 'name' => 'Vue.js & Tailwind CSS', 'icon' => 'laptop-code', 'order' => 2]
            );
        }

        if ($aiCat) {
            Category::updateOrCreate(
                ['slug' => 'machine-learning-python'],
                ['parent_id' => $aiCat->id, 'name' => 'Machine Learning & Python', 'icon' => 'cpu', 'order' => 1]
            );
        }

        // 3. Bổ sung Mã giảm giá mẫu (SCR-ADM-04)
        $couponWelcome = Coupon::updateOrCreate(
            ['code' => 'WELCOME20'],
            [
                'discount_type' => 'percentage',
                'discount_value' => 20.00,
                'max_uses' => 100,
                'used_count' => 18,
                'expires_at' => Carbon::now()->addMonths(3),
            ]
        );

        $couponStudent = Coupon::updateOrCreate(
            ['code' => 'SINHVIEN100K'],
            [
                'discount_type' => 'fixed',
                'discount_value' => 100000.00,
                'max_uses' => 50,
                'used_count' => 12,
                'expires_at' => Carbon::now()->addMonths(2),
            ]
        );

        Coupon::updateOrCreate(
            ['code' => 'FLASH50'],
            [
                'discount_type' => 'percentage',
                'discount_value' => 50.00,
                'max_uses' => 20,
                'used_count' => 20, // Hết lượt
                'expires_at' => Carbon::now()->addDays(15),
            ]
        );

        Coupon::updateOrCreate(
            ['code' => 'TET2026'],
            [
                'discount_type' => 'percentage',
                'discount_value' => 30.00,
                'max_uses' => 200,
                'used_count' => 84,
                'expires_at' => Carbon::now()->subDays(10), // Hết hạn
            ]
        );

        // 4. Bổ sung Đơn hàng & Chi tiết đơn hàng 6 tháng gần nhất (SCR-ADM-01 & SCR-ADM-05)
        $students = User::where('role', 'student')->take(5)->get();
        $courses = Course::take(4)->get();

        if ($students->isNotEmpty() && $courses->isNotEmpty()) {
            $sampleOrders = [
                [
                    'order_code' => 'ORD-2026-1001',
                    'student' => $students[0],
                    'course' => $courses[0],
                    'coupon' => $couponWelcome,
                    'total' => 499000,
                    'discount' => 99800,
                    'final' => 399200,
                    'method' => 'vnpay',
                    'status' => 'completed',
                    'tx' => 'VNP14582901',
                    'date' => Carbon::now()->subMonths(4)->addDays(5),
                ],
                [
                    'order_code' => 'ORD-2026-1002',
                    'student' => $students[1] ?? $students[0],
                    'course' => $courses[1] ?? $courses[0],
                    'coupon' => null,
                    'total' => 699000,
                    'discount' => 0,
                    'final' => 699000,
                    'method' => 'vnpay',
                    'status' => 'completed',
                    'tx' => 'VNP14612044',
                    'date' => Carbon::now()->subMonths(3)->addDays(10),
                ],
                [
                    'order_code' => 'ORD-2026-1003',
                    'student' => $students[2] ?? $students[0],
                    'course' => $courses[0],
                    'coupon' => $couponStudent,
                    'total' => 499000,
                    'discount' => 100000,
                    'final' => 399000,
                    'method' => 'vnpay',
                    'status' => 'completed',
                    'tx' => 'VNP14691022',
                    'date' => Carbon::now()->subMonths(2)->addDays(3),
                ],
                [
                    'order_code' => 'ORD-2026-1004',
                    'student' => $students[3] ?? $students[0],
                    'course' => $courses[3] ?? $courses[0],
                    'coupon' => null,
                    'total' => 890000,
                    'discount' => 0,
                    'final' => 890000,
                    'method' => 'vnpay',
                    'status' => 'completed',
                    'tx' => 'VNP14750318',
                    'date' => Carbon::now()->subMonths(1)->addDays(8),
                ],
                [
                    'order_code' => 'ORD-2026-1005',
                    'student' => $students[4] ?? $students[0],
                    'course' => $courses[0],
                    'coupon' => null,
                    'total' => 499000,
                    'discount' => 0,
                    'final' => 499000,
                    'method' => 'vnpay',
                    'status' => 'completed',
                    'tx' => 'VNP14833981',
                    'date' => Carbon::now()->subDays(4),
                ],
                [
                    'order_code' => 'ORD-2026-1006',
                    'student' => $students[0],
                    'course' => $courses[1] ?? $courses[0],
                    'coupon' => $couponWelcome,
                    'total' => 699000,
                    'discount' => 139800,
                    'final' => 559200,
                    'method' => 'vnpay',
                    'status' => 'completed',
                    'tx' => 'VNP14899210',
                    'date' => Carbon::now()->subDays(1),
                ],
                [
                    'order_code' => 'ORD-2026-1007',
                    'student' => $students[1] ?? $students[0],
                    'course' => $courses[3] ?? $courses[0],
                    'coupon' => null,
                    'total' => 890000,
                    'discount' => 0,
                    'final' => 890000,
                    'method' => 'vnpay',
                    'status' => 'pending',
                    'tx' => null,
                    'date' => Carbon::now()->subHours(5),
                ],
            ];

            foreach ($sampleOrders as $o) {
                $order = Order::updateOrCreate(
                    ['order_code' => $o['order_code']],
                    [
                        'user_id' => $o['student']->id,
                        'coupon_id' => $o['coupon']?->id,
                        'total_amount' => $o['total'],
                        'discount_amount' => $o['discount'],
                        'final_amount' => $o['final'],
                        'payment_method' => $o['method'],
                        'payment_status' => $o['status'],
                        'transaction_id' => $o['tx'],
                        'created_at' => $o['date'],
                        'updated_at' => $o['date'],
                    ]
                );

                OrderItem::updateOrCreate(
                    ['order_id' => $order->id, 'course_id' => $o['course']->id],
                    ['price' => $o['total']]
                );
            }
        }
    }
}
