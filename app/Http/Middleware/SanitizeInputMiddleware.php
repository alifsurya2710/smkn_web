<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SanitizeInputMiddleware
{
    /**
     * Handle an incoming request.
     * Membersihkan input string dari potensi XSS payload tanpa merusak format data.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $input = $request->all();

        // Daftar key yang dikecualikan (misal: password dan konten artikel berita dengan format HTML)
        $exceptKeys = [
            'password',
            'password_confirmation',
            'content', // editor WYSIWYG konten berita
            'body',
        ];

        array_walk_recursive($input, function (&$value, $key) use ($exceptKeys) {
            if (is_string($value) && !in_array($key, $exceptKeys, true)) {
                // Hapus tag HTML script, iframe, event handlers, javascript:/vbscript:/data: URI yang berbahaya
                $clean = preg_replace('#<script(.*?)>(.*?)</script>#is', '', $value);
                $clean = preg_replace('#<(iframe|object|embed|svg)(.*?)>(.*?)</\1>#is', '', $clean);
                $clean = preg_replace('#(javascript|vbscript|data)\s*:#i', '', $clean);
                $clean = preg_replace('#\bon\w+\s*=#i', 'data-blocked=', $clean);
                $clean = strip_tags($clean); // Bersihkan sisa tag HTML dari input form umum
                $value = trim($clean);
            }
        });

        $request->merge($input);

        return $next($request);
    }
}
