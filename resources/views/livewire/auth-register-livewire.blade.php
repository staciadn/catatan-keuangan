<form wire:submit.prevent="register">
    <div class="card mx-auto" style="max-width: 360px;">
        <div class="card-body">
            <div>
                <div class="text-center mb-4">
                    <img src="/logo.png" alt="Logo" style="max-width: 80px;">
                    <h2 class="mt-3">Mendaftar</h2>
                    <p class="text-muted">Catatan Keuangan</p>
                </div>
                <hr>
                {{-- Nama --}}
                <div class="form-group mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" class="form-control" wire:model="name" placeholder="Nama lengkap">
                    @error('name')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>
                {{-- Alamat Email --}}
                <div class="form-group mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" wire:model="email" placeholder="contoh@email.com">
                    @error('email')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>
                {{-- Kata Sandi --}}
                <div class="form-group mb-3">
                    <label class="form-label">Kata Sandi</label>
                    <input type="password" class="form-control" wire:model="password" placeholder="Minimal 6 karakter">
                    @error('password')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Kirim --}}
                <div class="form-group mt-4">
                    <button type="submit" class="btn btn-primary w-100">Daftar</button>
                </div>

                <hr>
                <p class="text-center mb-0">Sudah memiliki akun? <a href="{{ route('auth.login') }}">Masuk</a></p>
            </div>
        </div>
    </div>
</form>