{{-- 
|--------------------------------------------------------------------------
| Login Page View
|--------------------------------------------------------------------------
| File ini merupakan tampilan (view) halaman login pada sistem autentikasi.
| Menggunakan Blade Component <x-auth.auth-layout> untuk mewarisi layout
| utama halaman autentikasi (misalnya: header, footer, CSS, dsb).
|
| Fitur yang digunakan:
| - Proteksi CSRF dengan @csrf
| - Routing otomatis dengan route('login') dan route('register')
| - Komponen Bootstrap Icons untuk ikon input
| - Validasi otomatis Laravel akan menampilkan error jika ada kesalahan
|   (jika ingin menampilkan error message, bisa tambahkan bagian @error)
--}}

<x-auth.auth-layout>
    {{-- Judul halaman login --}}
    <h1 class="auth-title">Log in.</h1>

    {{-- Form login: akan mengirim data ke route('login') dengan method POST --}}
    <form action="{{ route('login') }}" method="POST">
        {{-- Token CSRF wajib untuk keamanan agar request valid --}}
        @csrf

        {{-- Input email --}}
        <div class="form-group position-relative has-icon-left mb-4">
            <input 
                type="text" 
                class="form-control form-control-xl" 
                placeholder="Email" 
                name="email"
                required
                autofocus
            >
            <div class="form-control-icon">
                <i class="bi bi-person"></i> {{-- Ikon user --}}
            </div>
        </div>

        {{-- Input password --}}
        <div class="form-group position-relative has-icon-left mb-4">
            <input 
                type="password" 
                class="form-control form-control-xl" 
                placeholder="Password" 
                name="password"
                required
            >
            <div class="form-control-icon">
                <i class="bi bi-shield-lock"></i> {{-- Ikon kunci --}}
            </div>
        </div>

        {{-- Tombol submit untuk login --}}
        <button class="btn btn-primary btn-block btn-lg shadow-lg mt-5">
            Log in
        </button>
    </form>

    {{-- Link ke halaman registrasi --}}
    <div class="text-center mt-4 text-sm">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-bold">daftar di sini</a>
    </div>
</x-auth.auth-layout>
