{{-- 
|--------------------------------------------------------------------------
| Edit Profile Page View
|--------------------------------------------------------------------------
| File ini merupakan tampilan (view) halaman edit profil pengguna.
| Menggunakan Blade Component <x-layout> untuk mewarisi layout utama
| aplikasi (misalnya: sidebar, header, footer, CSS, dsb.).
|
| Fitur yang digunakan:
| - Proteksi CSRF dengan @csrf
| - Routing otomatis ke route update profile:
|   - route('profile.update.name')
|   - route('profile.update.email')
|   - route('profile.update.password')
| - Validasi Laravel (menampilkan pesan sukses melalui session)
| - Komponen Bootstrap Icons untuk ikon input
| - Atribut HTML5 seperti type="email", required untuk validasi tambahan
--}}

<x-layout title="Edit Profile">
    <section id="basic-vertical-layouts">
        <div class="row match-height">
            <div class="mx-auto">

                {{-- Update Name Card --}}
                <div class="card mb-4">
                    <div class="card-header">
                        <h4 class="card-title">Update Name</h4>
                    </div>
                    <div class="card-body">
                        {{-- Pesan sukses update nama --}}
                        @if (session('success_name'))
                            <div class="alert alert-success">{{ session('success_name') }}</div>
                        @endif

                        {{-- Form update nama --}}
                        <form method="POST" action="{{ route('profile.update.name') }}">
                            @csrf @method('PUT')
                            <div class="form-group has-icon-left mb-3">
                                <label for="name">Name</label>
                                <div class="position-relative">
                                    <input 
                                        type="text" 
                                        name="name" 
                                        class="form-control"
                                        value="{{ old('name', $user->name) }}"
                                        required
                                    >
                                    <div class="form-control-icon">
                                        <i class="bi bi-person"></i>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">Update Name</button>
                        </form>
                    </div>
                </div>

                {{-- Update Email Card --}}
                <div class="card mb-4">
                    <div class="card-header">
                        <h4 class="card-title">Update Email</h4>
                    </div>
                    <div class="card-body">
                        {{-- Pesan sukses update email --}}
                        @if (session('success_email'))
                            <div class="alert alert-success">{{ session('success_email') }}</div>
                        @endif

                        {{-- Form update email --}}
                        <form method="POST" action="{{ route('profile.update.email') }}">
                            @csrf @method('PUT')
                            <div class="form-group has-icon-left mb-3">
                                <label for="email">Email</label>
                                <div class="position-relative">
                                    <input 
                                        type="email" 
                                        name="email" 
                                        class="form-control"
                                        value="{{ old('email', $user->email) }}"
                                        required
                                    >
                                    <div class="form-control-icon">
                                        <i class="bi bi-envelope"></i>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">Update Email</button>
                        </form>
                    </div>
                </div>

                {{-- Update Password Card --}}
                <div class="card mb-4">
                    <div class="card-header">
                        <h4 class="card-title">Update Password</h4>
                    </div>
                    <div class="card-body">
                        {{-- Pesan sukses update password --}}
                        @if (session('success_password'))
                            <div class="alert alert-success">{{ session('success_password') }}</div>
                        @endif

                        {{-- Form update password --}}
                        <form method="POST" action="{{ route('profile.update.password') }}">
                            @csrf @method('PUT')
                            
                            {{-- Current Password --}}
                            <div class="form-group has-icon-left mb-3">
                                <label>Current Password</label>
                                <div class="position-relative">
                                    <input 
                                        type="password" 
                                        name="current_password" 
                                        class="form-control" 
                                        required
                                    >
                                    <div class="form-control-icon">
                                        <i class="bi bi-lock"></i>
                                    </div>
                                </div>
                            </div>

                            {{-- New Password --}}
                            <div class="form-group has-icon-left mb-3">
                                <label>New Password</label>
                                <div class="position-relative">
                                    <input 
                                        type="password" 
                                        name="password" 
                                        class="form-control"
                                        required
                                    >
                                    <div class="form-control-icon">
                                        <i class="bi bi-lock-fill"></i>
                                    </div>
                                </div>
                            </div>

                            {{-- Confirm Password --}}
                            <div class="form-group has-icon-left mb-3">
                                <label>Confirm Password</label>
                                <div class="position-relative">
                                    <input 
                                        type="password" 
                                        name="password_confirmation" 
                                        class="form-control"
                                        required
                                    >
                                    <div class="form-control-icon">
                                        <i class="bi bi-lock-fill"></i>
                                    </div>
                                </div>
                            </div>

                            {{-- Tombol submit update password --}}
                            <button type="submit" class="btn btn-primary">Update Password</button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>
</x-layout>
