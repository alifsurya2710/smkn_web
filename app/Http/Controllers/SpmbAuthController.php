<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class SpmbAuthController extends Controller
{
    /**
     * Get a fresh math captcha for SPMB (AJAX)
     */
    public function captcha(Request $request)
    {
        $type = $request->query('type', 'spmb_login');
        $validTypes = ['spmb_login', 'spmb_register'];
        if (!in_array($type, $validTypes)) {
            $type = 'spmb_login';
        }

        $captcha = \App\Services\MathCaptchaService::generate($type);

        return response()->json([
            'question' => "{$captcha['num1']} {$captcha['op']} {$captcha['num2']} = ?",
            'num1'     => $captcha['num1'],
            'op'       => $captcha['op'],
            'num2'     => $captcha['num2'],
        ]);
    }

    /**
     * Handle SPMB Login (AJAX)
     */
    public function login(Request $request)
    {
        $throttleKey = Str::transliterate(Str::lower($request->input('email', '')) . '|' . $request->ip());

        // Cek apakah sedang terkena pembatasan login (maks 3x gagal, lockout 120 detik)
        if (RateLimiter::tooManyAttempts($throttleKey, 3)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $minutes = floor($seconds / 60);
            $remSeconds = $seconds % 60;
            $timeStr = $minutes > 0 ? "{$minutes} menit {$remSeconds} detik" : "{$remSeconds} detik";

            return response()->json([
                'success' => false,
                'locked' => true,
                'seconds' => $seconds,
                'message' => "Terlalu banyak percobaan login yang gagal (3x salah). Silakan tunggu {$timeStr} lagi untuk melakukan login kembali.",
            ], 429);
        }

        $credentials = $request->validate([
            'email'        => ['required', 'string', 'email'],
            'password'     => ['required', 'string'],
            'math_captcha' => ['required', 'numeric', function ($attribute, $value, $fail) {
                if (!\App\Services\MathCaptchaService::validate('spmb_login', $value)) {
                    $fail('Jawaban hitung cepat captcha salah. Silakan coba lagi.');
                }
            }],
        ], [
            'email.required'        => 'Alamat email wajib diisi.',
            'email.email'           => 'Format email tidak valid.',
            'password.required'     => 'Kata sandi wajib diisi.',
            'math_captcha.required' => 'Harap isi jawaban perhitungan matematika.',
            'math_captcha.numeric'  => 'Jawaban captcha harus berupa angka.',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            // Bersihkan limiter jika login berhasil
            RateLimiter::clear($throttleKey);

            $request->session()->regenerate();

            return response()->json([
                'success' => true,
                'message' => 'Login berhasil! Memuat formulir...',
                'user'    => Auth::user(),
            ]);
        }

        // Catat kegagalan login dengan masa simpan lockout 120 detik (2 menit)
        RateLimiter::hit($throttleKey, 120);
        $attemptsLeft = RateLimiter::remaining($throttleKey, 3);
        $isLocked = RateLimiter::tooManyAttempts($throttleKey, 3);
        $seconds = $isLocked ? RateLimiter::availableIn($throttleKey) : 0;

        $errorMessage = 'Email atau kata sandi yang Anda masukkan salah.';
        if ($isLocked) {
            $minutes = floor($seconds / 60);
            $remSeconds = $seconds % 60;
            $timeStr = $minutes > 0 ? "{$minutes} menit {$remSeconds} detik" : "{$remSeconds} detik";
            $errorMessage = "Anda telah salah memasukkan data sebanyak 3x. Silakan tunggu {$timeStr} untuk mencoba login kembali.";
        } elseif ($attemptsLeft > 0) {
            $errorMessage .= " Sisa percobaan login: {$attemptsLeft}x.";
        }

        return response()->json([
            'success' => false,
            'locked'  => $isLocked,
            'seconds' => $seconds,
            'message' => $errorMessage,
        ], 422);
    }

    /**
     * Handle SPMB Register (AJAX)
     */
    public function register(Request $request)
    {
        $request->validate([
            'target_jenjang'=> ['required', 'in:ra,kober'],
            'student_name' => ['required', 'string', 'max:255'],
            'name'         => ['required', 'string', 'max:255'],
            'email'        => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'no_telp'      => ['required', 'string', 'max:20'],
            'password'     => [
                'required',
                'string',
                'confirmed',
                'min:8',
                'regex:/[A-Z]/',
                'regex:/[a-z]/',
                'regex:/[0-9]/',
                'regex:/[@$!%*?&]/',
            ],
            'math_captcha' => ['required', 'numeric', function ($attribute, $value, $fail) {
                if (!\App\Services\MathCaptchaService::validate('spmb_register', $value)) {
                    $fail('Jawaban hitung cepat captcha salah. Silakan coba lagi.');
                }
            }],
        ], [
            'target_jenjang.required' => 'Pilih jenjang tujuan pendaftaran (RA atau KOBER).',
            'student_name.required' => 'Nama calon murid / siswa wajib diisi.',
            'name.required'         => 'Nama lengkap orang tua / wali wajib diisi.',
            'email.required'        => 'Alamat email wajib diisi.',
            'email.unique'          => 'Alamat email ini sudah terdaftar.',
            'no_telp.required'      => 'Nomor telepon / WhatsApp wajib diisi.',
            'password.required'     => 'Kata sandi wajib diisi.',
            'password.confirmed'    => 'Konfirmasi kata sandi tidak cocok.',
            'password.min'          => 'Kata sandi minimal 8 karakter.',
            'password.regex'        => 'Kata sandi harus mengandung huruf besar (A-Z), huruf kecil (a-z), angka (0-9), dan simbol (@$!%*?&).',
            'math_captcha.required' => 'Harap isi jawaban perhitungan matematika.',
            'math_captcha.numeric'  => 'Jawaban captcha harus berupa angka.',
        ]);

        $user = User::create([
            'name'           => $request->name,
            'email'          => $request->email,
            'no_telp'        => $request->no_telp,
            'target_jenjang' => $request->target_jenjang ?? 'ra',
            'password'       => Hash::make($request->password),
        ]);

        // Simpan nama calon murid & jenjang ke session agar otomatis terisi di formulir SPMB setelah register
        session([
            'spmb_student_name' => $request->student_name,
            'spmb_target_jenjang' => $request->target_jenjang ?? 'ra',
        ]);

        // Berikan role pendaftar jika ada, atau buat jika belum ada
        try {
            Role::firstOrCreate(['name' => 'pendaftar']);
            $user->assignRole('pendaftar');
        } catch (\Exception $e) {
            // Ignore if role system is bypassed
        }

        Auth::login($user);
        $request->session()->regenerate();

        return response()->json([
            'success' => true,
            'message' => 'Akun pendaftar berhasil dibuat! Memuat formulir...',
            'user'    => $user,
        ]);
    }

    /**
     * Cek sisa kuota pengiriman & verifikasi OTP SPMB (AJAX)
     */
    public function checkOtpStatus(Request $request)
    {
        $normalizedEmail = Str::lower(trim($request->query('email', '')));
        $sendOtpKey = 'spmb_send_otp_' . date('Ymd') . '_' . md5($normalizedEmail . '|' . $request->ip());
        $verifyOtpKey = 'spmb_verify_otp_' . date('Ymd') . '_' . md5($normalizedEmail . '|' . $request->ip());

        $remainingSends = RateLimiter::remaining($sendOtpKey, 3);
        $remainingVerifies = RateLimiter::remaining($verifyOtpKey, 3);

        return response()->json([
            'remainingSends'    => $remainingSends,
            'remainingVerifies' => $remainingVerifies,
            'sendLocked'        => RateLimiter::tooManyAttempts($sendOtpKey, 3),
            'verifyLocked'      => RateLimiter::tooManyAttempts($verifyOtpKey, 3),
        ]);
    }

    /**
     * Kirim OTP untuk Lupa Sandi Akun Pendaftar SPMB
     * Batas: Maksimal 3x kirim / kirim ulang kode OTP per hari (reset besok)
     */
    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email'    => 'Format alamat email tidak valid.',
        ]);

        $normalizedEmail = Str::lower(trim($request->email));
        $sendOtpKey = 'spmb_send_otp_' . date('Ymd') . '_' . md5($normalizedEmail . '|' . $request->ip());

        // Hitung sisa detik hingga tengah malam (besok hari)
        $secondsUntilTomorrow = max(60, now()->endOfDay()->diffInSeconds(now()));

        if (RateLimiter::tooManyAttempts($sendOtpKey, 3)) {
            $hours = ceil($secondsUntilTomorrow / 3600);
            return response()->json([
                'success' => false,
                'locked'  => true,
                'message' => "Anda telah mencapai batas maksimal pengiriman kode OTP (3x dalam 1 hari). Demi keamanan, silakan coba lagi besok hari (~{$hours} jam lagi).",
            ], 429);
        }

        // Catat percobaan pengiriman OTP (berlaku hingga akhir hari / besok)
        RateLimiter::hit($sendOtpKey, $secondsUntilTomorrow);
        $remainingSends = RateLimiter::remaining($sendOtpKey, 3);

        $user = User::where('email', $request->email)->first();

        if ($user) {
            // Generate 6 digit numeric OTP
            $otp = (string) random_int(100000, 999999);

            // Simpan OTP di session dengan kedaluwarsa 10 menit
            session([
                'spmb_reset_email'   => $user->email,
                'spmb_reset_otp'     => $otp,
                'spmb_reset_expires' => now()->addMinutes(10)->timestamp,
            ]);

            // Kirim email OTP
            try {
                \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\SpmbOtpMail($otp, $user->name));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Gagal mengirim email OTP SPMB: ' . $e->getMessage());
            }
        }

        $message = "Jika alamat email terdaftar, kode OTP telah dikirim ke {$request->email}. Sisa kuota kirim reset kata sandi hari ini: {$remainingSends}x.";

        return response()->json([
            'success'        => true,
            'message'        => $message,
            'remainingSends' => $remainingSends,
        ]);
    }

    /**
     * Verifikasi OTP dan Update Kata Sandi Baru
     * Batas: Maksimal 3x percobaan verifikasi kode OTP salah per hari (reset besok)
     */
    public function resetPassword(Request $request)
    {
        $normalizedEmail = Str::lower(trim($request->email ?? ''));
        $verifyOtpKey = 'spmb_verify_otp_' . date('Ymd') . '_' . md5($normalizedEmail . '|' . $request->ip());
        $secondsUntilTomorrow = max(60, now()->endOfDay()->diffInSeconds(now()));

        if (RateLimiter::tooManyAttempts($verifyOtpKey, 3)) {
            $hours = ceil($secondsUntilTomorrow / 3600);
            return response()->json([
                'success' => false,
                'locked'  => true,
                'message' => "Anda telah salah memasukkan kode OTP sebanyak 3x hari ini. Akses pengisian diblokir demi keamanan. Silakan coba reset kata sandi lagi besok hari (~{$hours} jam lagi).",
            ], 429);
        }

        $request->validate([
            'email'    => 'required|email',
            'otp'      => 'required|string|size:6',
            'password' => [
                'required',
                'string',
                'confirmed',
                'min:8',
                'regex:/[A-Z]/',
                'regex:/[a-z]/',
                'regex:/[0-9]/',
                'regex:/[@$!%*?&]/',
            ],
        ], [
            'otp.required'       => 'Kode OTP wajib diisi.',
            'otp.size'           => 'Kode OTP harus berupa 6 digit angka.',
            'password.required'  => 'Kata sandi baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            'password.min'       => 'Kata sandi minimal 8 karakter.',
            'password.regex'     => 'Kata sandi harus mengandung huruf besar, huruf kecil, angka, dan simbol (@$!%*?&).',
        ]);

        $sessionEmail = session('spmb_reset_email');
        $sessionOtp = session('spmb_reset_otp');
        $sessionExpires = session('spmb_reset_expires');

        if (!$sessionOtp || !$sessionExpires || now()->timestamp > $sessionExpires) {
            return response()->json([
                'success' => false,
                'message' => 'Kode OTP telah kedaluwarsa (lebih dari 10 menit). Silakan minta kode OTP baru.',
            ], 422);
        }

        if (!is_string($sessionEmail) || !hash_equals(Str::lower($sessionEmail), $normalizedEmail) || !hash_equals((string) $sessionOtp, (string) $request->otp)) {
            RateLimiter::hit($verifyOtpKey, $secondsUntilTomorrow);
            $remainingAttempts = RateLimiter::remaining($verifyOtpKey, 3);
            $isBlocked = RateLimiter::tooManyAttempts($verifyOtpKey, 3);

            if ($isBlocked) {
                $hours = ceil($secondsUntilTomorrow / 3600);
                return response()->json([
                    'success' => false,
                    'locked'  => true,
                    'message' => "Kode OTP salah. Anda telah mencapai batas maksimal 3x salah verifikasi. Akses ditutup dan dapat dicoba lagi besok hari (~{$hours} jam lagi).",
                ], 429);
            }

            return response()->json([
                'success' => false,
                'message' => "Kode OTP yang Anda masukkan salah. Sisa percobaan verifikasi hari ini: {$remainingAttempts}x.",
            ], 422);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Pengguna tidak ditemukan.',
            ], 404);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        // Bersihkan session OTP dan limiter verifikasi karena berhasil
        session()->forget(['spmb_reset_email', 'spmb_reset_otp', 'spmb_reset_expires']);
        RateLimiter::clear($verifyOtpKey);

        return response()->json([
            'success' => true,
            'message' => 'Kata sandi berhasil diperbarui! Silakan masuk dengan kata sandi baru Anda.',
        ]);
    }
}
