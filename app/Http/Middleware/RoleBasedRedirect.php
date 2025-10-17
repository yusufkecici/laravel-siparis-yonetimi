<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleBasedRedirect
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $role = Auth::user()->role;

        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        } 
        // YENİ: Artık şubeyi de kendi özel paneline yönlendiriyoruz.
        elseif ($role === 'sube') {
            return redirect()->route('sube.dashboard');
        }

        // Eğer bir rolü yoksa (olmamalı ama önlem amaçlı) veya bir sorun olursa, çıkış yaptır.
        Auth::logout();
        return redirect('/login')->with('error', 'Hesap rolünüz tanımsız olduğu için çıkış yapıldı.');
    }
}