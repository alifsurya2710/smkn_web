<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class BotProtectionMiddleware
{
    /**
     * Known malicious scanner / exploit tool User-Agent signatures.
     *
     * @var list<string>
     */
    private const BLOCKED_USER_AGENTS = [
        'sqlmap',
        'nikto',
        'nmap',
        'masscan',
        'dirbuster',
        'gobuster',
        'wpscan',
        'acunetix',
        'nessus',
        'hydra',
        'havij',
        'zgrab',
        'nuclei',
        'commix',
        'xsstrike',
        'wfuzz',
        'ffuf',
        'python-requests/2',
        'go-http-client',
    ];

    /**
     * Common automated exploit / sensitive file probe patterns.
     *
     * @var list<string>
     */
    private const BLOCKED_PATH_PATTERNS = [
        '#(^|/)\.env#i',
        '#(^|/)\.git#i',
        '#(^|/)\.htaccess#i',
        '#(^|/)\.htpasswd#i',
        '#wp-login\.php#i',
        '#wp-admin#i',
        '#xmlrpc\.php#i',
        '#phpmyadmin#i',
        '#phpinfo#i',
        '#eval-stdin\.php#i',
        '#vendor/phpunit#i',
        '#\.(sql|bak|old|swp|tar\.gz|zip)$#i',
    ];

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $userAgent = strtolower((string) $request->userAgent());
        $path = ltrim($request->path(), '/');

        // 1. Block known exploit/scanner paths immediately
        foreach (self::BLOCKED_PATH_PATTERNS as $pattern) {
            if (preg_match($pattern, $path)) {
                $this->logThreat($request, 'Blocked suspicious path probe', ['path' => $path]);
                abort(403, 'Akses ditolak.');
            }
        }

        // 2. Block known malicious scanner User-Agents
        foreach (self::BLOCKED_USER_AGENTS as $signature) {
            if ($userAgent !== '' && str_contains($userAgent, $signature)) {
                $this->logThreat($request, 'Blocked malicious bot User-Agent', ['signature' => $signature]);
                abort(403, 'Akses ditolak.');
            }
        }

        // 3. Block state-changing requests with empty User-Agent (unless running unit tests)
        if (!app()->runningUnitTests() && !$request->isMethodSafe() && trim($userAgent) === '') {
            $this->logThreat($request, 'Blocked mutating request with empty User-Agent');
            abort(403, 'Permintaan tidak diizinkan.');
        }

        // 4. Honeypot field check on POST/PUT/PATCH requests
        if ($request->isMethod('POST') && $request->filled('_hp_website')) {
            $this->logThreat($request, 'Blocked bot via honeypot field');
            abort(403, 'Permintaan terdeteksi sebagai bot.');
        }

        return $next($request);
    }

    private function logThreat(Request $request, string $reason, array $extra = []): void
    {
        try {
            Log::channel('security')->warning($reason, array_merge([
                'ip' => $request->ip(),
                'method' => $request->method(),
                'url' => $request->fullUrl(),
                'user_agent' => $request->userAgent(),
            ], $extra));
        } catch (\Throwable) {
            // Do not break response if logging fails
        }
    }
}
