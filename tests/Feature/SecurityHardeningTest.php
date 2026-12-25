<?php

namespace Tests\Feature;

use App\Models\StudentReport;
use App\Models\User;
use App\Support\HtmlSanitizer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_bot_protection_blocks_sensitive_paths_and_scanners(): void
    {
        $this->get('/.env')->assertStatus(403);
        $this->get('/wp-login.php')->assertStatus(403);
        $this->get('/phpmyadmin')->assertStatus(403);

        $this->withHeaders(['User-Agent' => 'sqlmap/1.7'])
            ->get('/')
            ->assertStatus(403);

        $this->withHeaders(['User-Agent' => 'Mozilla/5.0'])
            ->post('/testimoni', ['_hp_website' => 'http://spam.example.com'])
            ->assertStatus(403);
    }

    public function test_security_headers_are_present(): void
    {
        $response = $this->withHeaders(['User-Agent' => 'Mozilla/5.0'])->get('/login');

        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Cross-Origin-Opener-Policy', 'same-origin');
        $response->assertHeader('X-Permitted-Cross-Domain-Policies', 'none');
        $this->assertStringContainsString("object-src 'none'", (string) $response->headers->get('Content-Security-Policy'));
    }

    public function test_html_sanitizer_strips_xss_payloads(): void
    {
        $dirty = '<p>Berita <strong>Sekolah</strong></p><script>alert(1)</script><img src="x" onerror="alert(2)"><a href="javascript:alert(3)">Klik</a><a href="https://example.com" target="_blank">Resmi</a>';
        $clean = HtmlSanitizer::clean($dirty);

        $this->assertStringContainsString('<p>Berita <strong>Sekolah</strong></p>', $clean);
        $this->assertStringNotContainsString('<script', $clean);
        $this->assertStringNotContainsString('onerror', $clean);
        $this->assertStringNotContainsString('javascript:', $clean);
        $this->assertStringContainsString('rel="noopener noreferrer"', $clean);
    }

    public function test_user_model_hides_oauth_tokens(): void
    {
        $user = new User([
            'name' => 'Test',
            'email' => 'test@example.com',
            'social_token' => 'secret-token',
            'social_refresh_token' => 'secret-refresh',
        ]);

        $array = $user->toArray();

        $this->assertArrayNotHasKey('social_token', $array);
        $this->assertArrayNotHasKey('social_refresh_token', $array);
        $this->assertArrayNotHasKey('password', $array);
    }

    public function test_invalid_social_provider_returns_404(): void
    {
        $this->withHeaders(['User-Agent' => 'Mozilla/5.0'])
            ->get('/auth/invalidprovider/redirect')
            ->assertStatus(404);
    }

    public function test_erapor_verify_requires_exact_name_match(): void
    {
        Role::firstOrCreate(['name' => 'siswa']);

        StudentReport::create([
            'nama' => 'Ahmad Budi Santoso',
            'nisn' => '1234567890',
            'kelas' => 'X',
            'semester' => 'Ganjil',
            'file_path' => 'private/rapor/test.pdf',
            'file_name' => 'test.pdf',
        ]);

        // Partial match must fail
        $this->withHeaders(['User-Agent' => 'Mozilla/5.0'])
            ->post('/e-rapor/verify', [
                'username' => 'a',
                'nisn' => '1234567890',
            ])
            ->assertSessionHas('error');

        $this->assertNull(session('rapor_verified'));

        // Exact case-insensitive match must succeed
        $this->withHeaders(['User-Agent' => 'Mozilla/5.0'])
            ->post('/e-rapor/verify', [
                'username' => 'ahmad budi santoso',
                'nisn' => '1234567890',
            ])
            ->assertRedirect(route('e-rapor'));

        $this->assertTrue(session('rapor_verified'));
    }

    public function test_public_registration_does_not_assign_guru_role(): void
    {
        \App\Services\MathCaptchaService::generate('register');
        $answer = session('math_captcha_register');

        $response = $this->withHeaders(['User-Agent' => 'Mozilla/5.0'])
            ->post('/register', [
                'name' => 'Calon Pendaftar',
                'email' => 'pendaftar@example.com',
                'password' => 'StrongPass1!',
                'password_confirmation' => 'StrongPass1!',
                'math_captcha' => $answer,
            ]);

        $response->assertRedirect(route('dashboard', absolute: false));

        $user = User::where('email', 'pendaftar@example.com')->firstOrFail();
        $this->assertFalse($user->hasRole('guru'));
        $this->assertTrue($user->hasRole('pendaftar'));
    }
}
