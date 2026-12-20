<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    /**
     * SCR-STU-09: Trang Tra cứu & Xác thực Chứng chỉ công khai
     */
    public function verifyForm(Request $request)
    {
        $code = strtoupper(trim((string) $request->query('code', '')));
        $certificate = null;
        $searched = false;

        if ($code !== '') {
            $searched = true;
            $certificate = Certificate::with(['user', 'course.instructor'])
                ->where('certificate_code', $code)
                ->first();
        }

        return view('student.certificate_verify', compact('code', 'certificate', 'searched'));
    }

    /**
     * SCR-STU-09: Xem & In Chứng chỉ Điện tử (PDF Print Ready)
     */
    public function show(string $code)
    {
        $certificate = Certificate::with(['user', 'course.instructor.instructorProfile'])
            ->where('certificate_code', strtoupper(trim($code)))
            ->firstOrFail();

        return view('student.certificate_show', compact('certificate'));
    }
}
