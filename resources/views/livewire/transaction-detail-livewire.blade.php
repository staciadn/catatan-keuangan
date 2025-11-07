<div class="mt-3">
    <div class="card">
        <div class="card-header">
            <a href="{{ route('app.home') }}" class="text-decoration-none">
                <small class="text-muted">
                    <i class="bi bi-arrow-left"></i> Kembali
                </small>
            </a>
            <div class="d-flex align-items-center mt-2">
                <div class="flex-fill">
                    <h3 class="mb-0">{{ $transaction->title }}</h3>
                    <small class="text-muted">
                        @if($transaction->type === 'income')
                            <span class="badge bg-success">Pemasukan</span>
                        @else
                            <span class="badge bg-danger">Pengeluaran</span>
                        @endif
                        @if($transaction->category)
                            <span class="badge bg-secondary">{{ $transaction->category }}</span>
                        @endif
                    </small>
                </div>
            </div>
        </div>
        <div class="card-body">
            {{-- Transaction Info --}}
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="text-muted small">Jumlah</label>
                        <h2 class="mb-0 {{ $transaction->type === 'income' ? 'text-success' : 'text-danger' }}">
                            {{ $transaction->type === 'income' ? '+' : '-' }} 
                            Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                        </h2>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="text-muted small">Tanggal Transaksi</label>
                        <p class="mb-0 fs-5">
                            <i class="bi bi-calendar-event"></i>
                            {{ date('d F Y', strtotime($transaction->transaction_date)) }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="text-muted small">Dibuat pada</label>
                        <p class="mb-0">{{ date('d F Y, H:i', strtotime($transaction->created_at)) }}</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="text-muted small">Terakhir diubah</label>
                        <p class="mb-0">{{ date('d F Y, H:i', strtotime($transaction->updated_at)) }}</p>
                    </div>
                </div>
            </div>

            @if($transaction->description)
                <div class="mb-4">
                    <label class="text-muted small">Deskripsi</label>
                    <p class="mb-0" style="white-space: pre-line;">{{ $transaction->description }}</p>
                </div>
            @endif

            <hr>

            {{-- Receipt Section --}}
            <div class="mb-3">
                <div class="d-flex align-items-center mb-3">
                    <div class="flex-fill">
                        <h5 class="mb-0">📸 Bukti Transaksi</h5>
                    </div>
                    <div>
                        @if($transaction->receipt)
                            <button class="btn btn-sm btn-warning me-2" data-bs-target="#editReceiptModal" data-bs-toggle="modal">
                                <i class="bi bi-pencil"></i> Ubah
                            </button>
                            <button class="btn btn-sm btn-danger" wire:click="deleteReceipt" 
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus bukti ini?')">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        @else
                            <button class="btn btn-sm btn-primary" data-bs-target="#editReceiptModal" data-bs-toggle="modal">
                                <i class="bi bi-upload"></i> Upload Bukti
                            </button>
                        @endif
                    </div>
                </div>

                @if($transaction->receipt)
                    <div class="border rounded p-3 text-center">
                        <img src="{{ asset('storage/' . $transaction->receipt) }}" 
                             alt="Bukti Transaksi" 
                             class="img-fluid rounded shadow-sm"
                             style="max-height: 500px;">
                    </div>
                @else
                    <div class="border rounded p-5 text-center text-muted">
                        <i class="bi bi-image" style="font-size: 3rem;"></i>
                        <p class="mt-2 mb-0">Belum ada bukti transaksi</p>
                        <small>Upload foto struk atau bukti pembayaran</small>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Modals --}}
    @include('components.modals.transactions.edit-receipt')
</div>