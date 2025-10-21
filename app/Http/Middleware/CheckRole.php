<?php

/*
|--------------------------------------------------------------------------
| CheckRole Middleware
|--------------------------------------------------------------------------
| Middleware ini bertugas untuk memeriksa role user sebelum mengakses route tertentu.
| Jika user tidak login atau role tidak sesuai, maka akses akan diblokir (403 Forbidden).
|
| Fitur yang digunakan:
| - Memeriksa autentikasi menggunakan Auth::check()
| - Mengecek role user dengan Auth::user()->role
| - Menghentikan request jika role tidak sesuai menggunakan abort(403)
| - Mendukung passing parameter role langsung dari route
|
| Contoh penggunaan di route:
| Route::get('/admin', [AdminController::class, 'index'])->middleware('checkRole:admin');
*/

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * 🔹 Handle request masuk
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $role  Role yang diizinkan untuk mengakses route
     * @return \Symfony\Component\HttpFoundation\Response
     * 
     * Logic:
     * - Jika user tidak login (Auth::check() = false) => abort 403
     * - Jika role user tidak sama dengan role parameter => abort 403
     * - Jika valid => teruskan request ke route selanjutnya
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!Auth::check() || Auth::user()->role !== $role) {
            abort(403, "Forbidden");
        }

        return $next($request);
    }
}
