<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\StudentReport;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class StudentReportController extends Controller
{
    public function index()
    {
        // Check if verified in session
        if (!session('rapor_verified')) {
            return view('rapor.verify');
        }

        $nisn = session('rapor_student_nisn');
        $name = session('rapor_student_name');

        // Allow fetching by User ID if it was set, OR by NISN / Name
        $reports = StudentReport::where(function($query) use ($nisn, $name) {
                $query->where('nisn', $nisn)
                      ->orWhereHas('student', function($q) use ($nisn) {
                          $q->where('nisn', $nisn);
                      });
            })
            ->with('academicYear')
            ->latest()
            ->get();

        return view('rapor.index', compact('reports'));
    }

    public function verify(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255',
            'nisn'     => 'required|string|max:30',
        ]);

        $inputName = mb_strtolower(trim($request->username));
        $inputNisn = trim($request->nisn);
        $throttleKey = 'erapor_verify|' . $request->ip() . '|' . sha1($inputNisn);

        if (\Illuminate\Support\Facades\RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = \Illuminate\Support\Facades\RateLimiter::availableIn($throttleKey);
            return back()->with('error', "Terlalu banyak percobaan verifikasi yang gagal. Silakan tunggu {$seconds} detik sebelum mencoba kembali.");
        }

        // Cari laporan rapor dengan NISN dan nama lengkap yang cocok persis (case-insensitive)
        $report = StudentReport::where('nisn', $inputNisn)
            ->whereRaw('LOWER(TRIM(nama)) = ?', [$inputName])
            ->first();

        // Cari juga apakah ada User siswa yang terdaftar dengan nama persis (case-insensitive)
        $user = User::where('nisn', $inputNisn)
            ->whereRaw('LOWER(TRIM(name)) = ?', [$inputName])
            ->role('siswa')
            ->first();

        if ($report || $user) {
            \Illuminate\Support\Facades\RateLimiter::clear($throttleKey);
            $request->session()->regenerate();

            $studentName = $report ? $report->nama : $user->name;
            $studentNisn = $report ? $report->nisn : $user->nisn;
            $studentId   = $report ? ($report->student_id ?? null) : $user->id;

            session([
                'rapor_verified'     => true,
                'rapor_student_nisn' => $studentNisn,
                'rapor_student_name' => $studentName,
                'rapor_nisn'         => $studentNisn,
                'rapor_username'     => $studentName,
                'rapor_student_id'   => $studentId,
            ]);

            return redirect()->route('e-rapor');
        }

        \Illuminate\Support\Facades\RateLimiter::hit($throttleKey, 300);

        return back()->with('error', 'Data verifikasi tidak cocok. Silakan cek Nama Lengkap dan NISN Anda.');
    }

    public function logoutRapor(Request $request)
    {
        // Clear rapor session data
        session()->forget(['rapor_verified', 'rapor_student_nisn', 'rapor_student_name', 'rapor_student_id']);

        // If user is logged in via Breeze (role: siswa), also logout from Auth
        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return redirect()->route('e-rapor');
    }

    public function upload(Request $request)
    {
        $this->authorize('create', StudentReport::class);

        $request->validate([
            'student_id' => 'required|exists:users,id',
            'file' => 'required|file|mimes:xlsx,xls,pdf|max:5120', // 5MB Limit
        ]);

        $file = $request->file('file');
        $filename = 'rapor_' . $request->student_id . '_' . time() . '.' . $file->getClientOriginalExtension();
        
        // Store in private storage
        $path = $file->storeAs('private/rapor', $filename, 'local');

        StudentReport::create([
            'student_id' => $request->student_id,
            'file_path' => $path,
            'file_name' => $file->getClientOriginalName(),
        ]);

        return back()->with('success', 'Rapor berhasil diupload ke penyimpanan aman.');
    }

    public function download(StudentReport $report)
    {
        // Izinkan jika super_admin, admin, guru, ATAU sesi siswa terverifikasi cocok dengan NISN rapor
        $isAdminOrGuru = Auth::check() && Auth::user()->hasRole(['super_admin', 'super-admin', 'admin', 'guru']);
        $sessionNisn = session('rapor_student_nisn');
        $isOwnerBySession = session('rapor_verified') && $sessionNisn && ($sessionNisn === $report->nisn);
        $isOwnerById = session('rapor_student_id') && ($sessionNisn === $report->nisn || session('rapor_student_id') == $report->student_id);

        if (!$isAdminOrGuru && !$isOwnerBySession && !$isOwnerById) {
            abort(403, 'Akses ditolak. Anda tidak memiliki izin untuk mengunduh dokumen rapor ini.');
        }

        if (!request()->hasValidSignature()) {
            abort(403, 'Tautan unduhan tidak valid atau sudah kedaluwarsa.');
        }

        if (!\Illuminate\Support\Facades\Storage::disk('local')->exists($report->file_path)) {
            abort(404, 'File rapor tidak ditemukan.');
        }

        return \Illuminate\Support\Facades\Storage::disk('local')->download($report->file_path, $report->file_name);
    }
}
