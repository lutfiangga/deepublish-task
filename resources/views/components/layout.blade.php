{{-- 
|--------------------------------------------------------------------------
| Main Application Layout (Task Management)
|--------------------------------------------------------------------------
| File ini merupakan layout utama aplikasi Task Management berbasis Mazer
| Admin Dashboard. Layout ini digunakan untuk halaman internal setelah
| pengguna login, seperti Dashboard, Users, dan Tasks.
|
| Komponen utama:
| - Sidebar navigasi (menu + profil user)
| - Header responsif
| - Slot konten dinamis untuk setiap halaman
| - Footer standar
|
| Teknologi & aset yang digunakan:
| - Bootstrap 5
| - Mazer Admin Template
| - DataTables (jQuery Plugin)
| - Tema gelap/terang otomatis via initTheme.js
| - Blade slot untuk konten dinamis ({{ $slot }})
--}}

<!DOCTYPE html>
<html lang="en">

<head>
    {{-- Meta dan konfigurasi dasar --}}
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Token CSRF untuk keamanan request AJAX --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Judul halaman dinamis --}}
    <title>{{ $title ?? 'Task Management' }}</title>

    {{-- Favicon utama --}}
    <link rel="shortcut icon" href="{{ asset('assets/compiled/svg/favicon.svg') }}" type="image/x-icon">

    {{-- Favicon tambahan (base64) untuk fallback --}}
    <link rel="shortcut icon"
        href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACEAAAAiCAYAAADRcLDBAAAEs2lUWHRYTUw6Y29tLmFkb2JlLnhtcAAAAAAAPD94cGFja2V0IGJlZ2luPSLvu78iIGlkPSJXNU0wTXBDZWhpSHpyZVN6TlRjemtjOWQiPz4KPHg6eG1wbWV0YSB4bWxuczp4PSJhZG9iZTpuczptZXRhLyIgeDp4bXB0az0iWE1QIENvcmUgNS41LjAiPgogPHJkZjpSREYgeG1sbnM6cmRmPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5LzAyLzIyLXJkZi1zeW50YXgtbnMjIj4KICA8cmRmOkRlc2NyaXB0aW9uIHJkZjphYm91dD0iIi8+CiA8L3JkZjpSREY+CjwveDp4bXBtZXRhPg=="
        type="image/png">

    {{-- CSS Plugin: DataTables --}}
    <link rel="stylesheet" href="{{ asset('assets/extensions/datatables.net-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/compiled/css/table-datatable-jquery.css') }}">

    {{-- CSS Utama Aplikasi --}}
    <link rel="stylesheet" href="{{ asset('assets/compiled/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/compiled/css/app-dark.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/compiled/css/iconly.css') }}">
</head>

<body>
    {{-- Inisialisasi mode tema (terang / gelap) --}}
    <script src="{{ asset('assets/static/js/initTheme.js') }}"></script>

    <div id="app">
        {{-- ================= SIDEBAR ================= --}}
        <div id="sidebar">
            <div class="sidebar-wrapper active">
                {{-- Header Sidebar --}}
                <div class="sidebar-header position-relative">
                    <div class="d-flex justify-content-between align-items-center">
                        {{-- Logo aplikasi --}}
                        <div class="logo">
                            <a href="/"><img src="{{ asset('assets/compiled/svg/logo.svg') }}" alt="Logo"></a>
                        </div>

                        {{-- Tombol toggle tema dan sidebar --}}
                        <div class="theme-toggle d-flex gap-2 align-items-center mt-2">
                            {{-- Icon Sun/Moon (mode terang/gelap) --}}
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                viewBox="0 0 21 21" fill="none" stroke="currentColor" stroke-linecap="round"
                                stroke-linejoin="round">
                                <circle cx="10.5" cy="10.5" r="4" />
                            </svg>
                            <div class="form-check form-switch fs-6">
                                <input class="form-check-input me-0" type="checkbox" id="toggle-dark" style="cursor: pointer">
                                <label class="form-check-label"></label>
                            </div>
                        </div>

                        {{-- Tombol tutup sidebar (untuk tampilan mobile) --}}
                        <div class="sidebar-toggler x">
                            <a href="#" class="sidebar-hide d-xl-none d-block">
                                <i class="bi bi-x bi-middle"></i>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- ================= MENU ================= --}}
                <div class="sidebar-menu justify-content-between">
                    <ul class="menu">
                        <li class="sidebar-title">Menu</li>

                        {{-- Profil pengguna --}}
                        <div class="card">
                            <a href="{{ route('profile.edit') }}">
                                <div class="card-body py-4 px-4">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-xl">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=random&color=fff&bold=true"
                                                alt="Avatar">
                                        </div>
                                        <div class="ms-3 name">
                                            <h5 class="font-bold">{{ Auth::user()->name }}</h5>
                                            <h6 class="text-muted mb-0">{{ Auth::user()->role }}</h6>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>

                        {{-- Menu admin: Users --}}
                        @if (auth()->check() && auth()->user()->role === 'admin')
                            <li class="sidebar-item">
                                <a href="{{ route('users.index') }}" class="sidebar-link">
                                    <i class="bi bi-person-badge-fill"></i>
                                    <span>Users</span>
                                </a>
                            </li>
                        @endif

                        {{-- Menu umum: Tasks --}}
                        <li class="sidebar-item">
                            <a href="{{ route('tasks.index') }}" class="sidebar-link">
                                <i class="bi bi-file-earmark-medical-fill"></i>
                                <span>Tasks</span>
                            </a>
                        </li>

                        {{-- Tombol logout --}}
                        <li class="sidebar-item">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-danger w-100 mt-2">
                                    <i class="bi bi-box-arrow-right"></i>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- ================= MAIN CONTENT ================= --}}
        <div id="main">
            {{-- Header halaman --}}
            <header class="mb-3">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
            </header>

            {{-- Judul halaman dinamis --}}
            <div class="page-heading">
                <h3>{{ $title }}</h3>
            </div>

            {{-- Konten utama (slot Blade) --}}
            <div class="page-content">
                <section class="row">
                    {{ $slot }}
                </section>
            </div>

            {{-- Footer --}}
            <footer>
                <div class="footer clearfix mb-0 text-muted">
                    <div class="float-start">
                        <p>2023 &copy; Mazer</p>
                    </div>
                    <div class="float-end">
                        <p>
                            Crafted with 
                            <span class="text-danger"><i class="bi bi-heart-fill icon-mid"></i></span>
                            by <a href="https://saugi.me">Saugi</a>
                        </p>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    {{-- ================= JAVASCRIPT ================= --}}
    <script src="{{ asset('assets/static/js/components/dark.js') }}"></script>
    <script src="{{ asset('assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets/compiled/js/app.js') }}"></script>

    {{-- Plugin: jQuery & DataTables --}}
    <script src="{{ asset('assets/extensions/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/extensions/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/extensions/datatables.net-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
    <script src="{{ asset('assets/static/js/pages/datatables.js') }}"></script>
</body>

</html>
