<?php

/*
|--------------------------------------------------------------------------
| ProfileController
|--------------------------------------------------------------------------
| Controller ini bertanggung jawab untuk mengelola profil pengguna saat ini.
| File ini menangani:
| - Menampilkan halaman edit profil
| - Update nama pengguna
| - Update email pengguna
| - Update password pengguna
|
| Fitur yang digunakan:
| - Menggunakan form request custom untuk validasi (UpdateNameRequest,
|   UpdateEmailRequest, UpdatePasswordRequest)
| - Menggunakan Auth::user() untuk mengambil data user saat ini
| - Menggunakan Hash::make() untuk password baru
| - Mengirimkan flash message untuk menampilkan status sukses di view
*/

namespace App\Http\Controllers;

use App\Http\Requests\UpdateNameRequest;
use App\Http\Requests\UpdateEmailRequest;
use App\Http\Requests\UpdatePasswordRequest;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /**
     * 🔹 Tampilkan halaman edit profil
     * 
     * Mengirim data user saat ini ke view profile.edit
     */
    public function edit()
    {
        return view('profile.edit', [
            'user' => Auth::user(),
        ]);
    }

    /**
     * 🔹 Update Nama Pengguna
     * 
     * Memvalidasi input menggunakan UpdateNameRequest, kemudian
     * mengupdate nama user saat ini.
     * Setelah berhasil, redirect kembali ke halaman edit dengan flash message.
     */
    public function updateName(UpdateNameRequest $request)
    {
        $user = Auth::user();
        $user->update(['name' => $request->validated()['name']]);

        return back()->with('success_name', 'Nama berhasil diperbarui!');
    }

    /**
     * 🔹 Update Email Pengguna
     * 
     * Memvalidasi input menggunakan UpdateEmailRequest, kemudian
     * mengupdate email user saat ini.
     * Setelah berhasil, redirect kembali ke halaman edit dengan flash message.
     */
    public function updateEmail(UpdateEmailRequest $request)
    {
        $user = Auth::user();
        $user->update(['email' => $request->validated()['email']]);

        return back()->with('success_email', 'Email berhasil diperbarui!');
    }

    /**
     * 🔹 Update Password Pengguna
     * 
     * Memvalidasi input menggunakan UpdatePasswordRequest, kemudian
     * mengenkripsi password baru dengan Hash::make() dan menyimpannya.
     * Setelah berhasil, redirect kembali ke halaman edit dengan flash message.
     */
    public function updatePassword(UpdatePasswordRequest $request)
    {
        $user = Auth::user();
        $data = $request->validated();

        $user->update([
            'password' => Hash::make($data['password']),
        ]);

        return back()->with('success_password', 'Password berhasil diperbarui!');
    }
}
