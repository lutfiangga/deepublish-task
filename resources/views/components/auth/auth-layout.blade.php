{{-- 
|--------------------------------------------------------------------------
| Authentication Layout
|--------------------------------------------------------------------------
| File ini merupakan layout utama untuk halaman autentikasi (Login, Register,
| Forgot Password, dsb) pada sistem.
|
| Layout ini berfungsi sebagai template dasar yang membungkus konten form
| autentikasi melalui slot Blade: {{ $slot }}.
|
| Fitur dan komponen yang digunakan:
| - Bootstrap 5 dan CSS bawaan
| - Mode gelap (dark mode) melalui initTheme.js
| - Layout responsif dengan dua kolom (kiri: form, kanan: ilustrasi)
| - Favicon, logo, dan stylesheet diambil dari folder assets
--}}

<!DOCTYPE html>
<html lang="en">

<head>
    {{-- Meta Tag Standar --}}
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Judul halaman --}}
    <title>Auth</title>

    {{-- Favicon --}}
    <link rel="shortcut icon" href="{{ asset('assets/compiled/svg/favicon.svg') }}" type="image/x-icon">

    {{-- CSS Utama --}}
    <link rel="stylesheet" href="{{ asset('assets/compiled/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/compiled/css/app-dark.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/compiled/css/auth.css') }}">
</head>

<body>
    {{-- Inisialisasi tema (mode terang/gelap) --}}
    <script src="{{ asset('assets/static/js/initTheme.js') }}"></script>

    {{-- Wrapper utama untuk halaman autentikasi --}}
    <div id="auth">
        <div class="row h-100">
            {{-- Kolom kiri: berisi logo dan konten autentikasi --}}
            <div class="col-lg-5 col-12">
                <div id="auth-left">
                    {{-- Logo aplikasi --}}
                    <div class="auth-logo">
                        <a href="/">
                            <img src="{{ asset('assets/compiled/svg/logo.svg') }}" alt="Logo">
                        </a>
                    </div>

                    {{-- Slot konten: diisi oleh halaman turunan (Login, Register, dll) --}}
                    {{ $slot }}
                </div>
            </div>

            {{-- Kolom kanan: area dekoratif (bisa diisi ilustrasi atau gradient) --}}
            <div class="col-lg-7 d-none d-lg-block">
                <div id="auth-right"></div>
            </div>
        </div>
    </div>
</body>

</html>
