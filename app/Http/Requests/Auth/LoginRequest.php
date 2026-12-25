<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email'        => ['required', 'string', 'email'],
            'password'     => ['required', 'string'],
            'math_captcha' => ['required', 'numeric', function ($attribute, $value, $fail) {
                if (!\App\Services\MathCaptchaService::validate('login', $value)) {
                    $fail('Jawaban perhitungan matematika captcha salah. Silakan coba lagi.');
                }
            }],
        ];
    }

    public function messages(): array
    {
        return [
            'math_captcha.required' => 'Harap isi jawaban perhitungan matematika.',
            'math_captcha.numeric'  => 'Jawaban captcha harus berupa angka.',
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        if (! Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
            // Hit rate limiter dengan decay seconds 120 detik (2 menit)
            RateLimiter::hit($this->throttleKey(), 120);

            $attemptsLeft = RateLimiter::remaining($this->throttleKey(), 3);
            $isLocked = RateLimiter::tooManyAttempts($this->throttleKey(), 3);

            if ($isLocked) {
                $seconds = RateLimiter::availableIn($this->throttleKey());
                $minutes = floor($seconds / 60);
                $remSeconds = $seconds % 60;
                $timeStr = $minutes > 0 ? "{$minutes} menit {$remSeconds} detik" : "{$remSeconds} detik";

                session()->flash('lockout_seconds', $seconds);

                throw ValidationException::withMessages([
                    'email' => "Anda telah salah memasukkan data login sebanyak 3x. Akun diblokir sementara, silakan tunggu {$timeStr} untuk mencoba kembali.",
                ]);
            }

            $message = 'Username/email atau kata sandi yang Anda masukkan salah.';
            if ($attemptsLeft > 0) {
                $message .= " Sisa percobaan login: {$attemptsLeft}x.";
            }

            throw ValidationException::withMessages([
                'email' => $message,
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 3)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());
        $minutes = floor($seconds / 60);
        $remSeconds = $seconds % 60;
        $timeStr = $minutes > 0 ? "{$minutes} menit {$remSeconds} detik" : "{$remSeconds} detik";

        session()->flash('lockout_seconds', $seconds);

        throw ValidationException::withMessages([
            'email' => "Terlalu banyak percobaan login yang gagal (3x salah). Akun sementara diblokir, silakan tunggu {$timeStr} lagi sebelum mencoba kembali.",
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}
