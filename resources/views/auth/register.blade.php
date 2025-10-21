{{-- 
|--------------------------------------------------------------------------
| Register Page View
|--------------------------------------------------------------------------
| File ini merupakan tampilan (view) halaman registrasi pada sistem autentikasi.
| Menggunakan Blade Component <x-auth.auth-layout> untuk mewarisi layout
| utama halaman autentikasi (misalnya: header, footer, CSS, dsb).
|
| Fitur yang digunakan:
| - Proteksi CSRF dengan @csrf
| - Routing otomatis dengan route('register') dan route('login')
| - Validasi otomatis Laravel (menampilkan pesan error)
| - Komponen Bootstrap Icons untuk ikon input
| - Atribut HTML5 seperti required dan minlength untuk validasi tambahan
--}}

<x-auth.auth-layout>
    {{-- Judul halaman registrasi --}}
    <h1 class="auth-title">Register</h1>

    {{-- 🔹 Tampilkan error global (misalnya hasil dari Laravel validator) --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form registrasi: kirim data ke route('register') dengan method POST --}}
    <form action="{{ route('register') }}" method="POST" novalidate>
        {{-- Token CSRF wajib untuk keamanan agar request valid --}}
        @csrf

        {{-- Input nama lengkap --}}
        <div class="form-group position-relative has-icon-left mb-3">
            <input 
                type="text" 
                name="name" 
                value="{{ old('name') }}"
                class="form-control form-control-xl @error('name') is-invalid @enderror" 
                placeholder="Nama Lengkap"
                required
            >
            <div class="form-control-icon">
                <i class="bi bi-person"></i> {{-- Ikon user --}}
            </div>
            {{-- Pesan error untuk input nama --}}
            @error('name')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        {{-- Input email --}}
        <div class="form-group position-relative has-icon-left mb-3">
            <input 
                type="email" 
                name="email" 
                value="{{ old('email') }}"
                class="form-control form-control-xl @error('email') is-invalid @enderror" 
                placeholder="Alamat Email"
                required
            >
            <div class="form-control-icon">
                <i class="bi bi-envelope"></i> {{-- Ikon amplop --}}
            </div>
            {{-- Pesan error untuk input email --}}
            @error('email')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        {{-- Input password --}}
        <div class="form-group position-relative has-icon-left mb-3">
            <input 
                type="password" 
                name="password"
                class="form-control form-control-xl @error('password') is-invalid @enderror" 
                placeholder="Password"
                required 
                minlength="6"
            >
            <div class="form-control-icon">
                <i class="bi bi-shield-lock"></i> {{-- Ikon kunci --}}
            </div>
            {{-- Pesan error untuk input password --}}
            @error('password')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        {{-- Input konfirmasi password --}}
        <div class="form-group position-relative has-icon-left mb-3">
            <input 
                type="password" 
                name="password_confirmation" 
                class="form-control form-control-xl"
                placeholder="Konfirmasi Password" 
                required 
                minlength="6"
            >
            <div class="form-control-icon">
                <i class="bi bi-shield-check"></i> {{-- Ikon konfirmasi --}}
            </div>
        </div>

        {{-- Tombol submit untuk registrasi --}}
        <button class="btn btn-primary btn-block btn-lg shadow-lg mt-4">
            Daftar
        </button>
    </form>

    {{-- Link ke halaman login --}}
    <div class="text-center mt-4 text-sm">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-bold">Login di sini</a>
    </div>
</x-auth.auth-layout>
