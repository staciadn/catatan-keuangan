<form wire:submit.prevent="login">
    <div class="card mx-auto" style="max-width: 360px;">
        <div class="card-body">
            <div>
                <div class="text-center mb-4">
                    <img src="/logo.png" alt="Logo" style="max-width: 80px;">
                    <h2 class="mt-3">Masuk</h2>
                    <p class="text-muted">Catatan Keuangan</p>
                </div>
                <hr>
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
                    <input type="password" class="form-control" wire:model="password" placeholder="••••••••">
                    @error('password')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Kirim --}}
                <div class="form-group mt-4">
                    <button type="submit" class="btn btn-primary w-100">Masuk</button>
                </div>

                <hr>
                <p class="text-center mb-0">Belum memiliki akun? <a href="{{ route('auth.register') }}">Daftar</a></p>
            </div>
        </div>
    </div>
</form>