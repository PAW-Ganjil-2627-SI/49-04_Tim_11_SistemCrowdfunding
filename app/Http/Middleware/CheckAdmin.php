<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAdmin
{

    public function handle(Request $request, Closure $next): Response
    {

        if (!Auth::check()) {
           
            return redirect('/')->with('error', 'Akses ditolak! Anda harus login terlebih dahulu untuk mengelola program.');
        }

       
        return $next($request);
    }
}