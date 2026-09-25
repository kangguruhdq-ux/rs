<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserNotSuspended
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->is_suspended) {
            $reason = Auth::user()->suspension_reason ?: 'Pelanggaran kebijakan rumah sakit.';
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'login' => "Akun Anda telah ditangguhkan: {$reason}. Silakan hubungi bagian administrasi rumah sakit.",
            ]);
        }

        return $next($request);
    }
}
