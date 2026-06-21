<?php

namespace App\Http\Middleware;

use App\Models\VisitorLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class TrackVisitor
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->isMethod('GET') && ! $request->expectsJson()) {
            try {
                VisitorLog::create([
                    'visitor_hash' => hash(
                        'sha256',
                        ($request->ip() ?? 'unknown').'|'.
                        ($request->userAgent() ?? 'unknown').'|'.
                        now()->toDateString()
                    ),
                    'path' => '/'.ltrim($request->path(), '/'),
                    'page_type' => $request->route()?->getName(),
                    'referrer' => $request->headers->get('referer'),
                    'device_type' => str_contains(
                        strtolower((string) $request->userAgent()),
                        'mobile'
                    ) ? 'mobile' : 'desktop',
                    'browser' => mb_substr((string) $request->userAgent(), 0, 80),
                    'visited_at' => now(),
                ]);
            } catch (Throwable) {
                // Statistik tidak boleh menyebabkan halaman publik gagal.
            }
        }

        return $response;
    }
}
