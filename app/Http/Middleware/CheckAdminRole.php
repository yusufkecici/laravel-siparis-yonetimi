<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // YENİ: Oturum kontrolü için ekledik.
use Symfony\Component\HttpFoundation\Response;

class CheckAdminRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Kullanıcı giriş yapmış mı VE rolü 'admin' mi diye kontrol et.
        if (Auth::check() && Auth::user()->role === 'admin') {
            // Eğer her iki şart da doğruysa, kullanıcının istediği sayfaya gitmesine izin ver.
            return $next($request);
        }

        // 2. Eğer şartlar sağlanmıyorsa (giriş yapmamış veya rolü admin değilse)...
        // abort(403) komutu "Erişim Reddedildi" anlamına gelen bir hata sayfası gösterir.
        abort(403, 'Bu sayfaya erişim yetkiniz bulunmamaktadır.');
    }
}