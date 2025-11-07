<div class="mt-3">
    {{-- Header --}}
    <div class="card mb-3">
        <div class="card-header d-flex align-items-center">
            <div class="flex-fill">
                <h3 class="mb-0">Hai, {{ $auth->name }} 👋</h3>
                <small class="text-muted">Kelola keuangan Anda dengan mudah</small>
            </div>
            <div>
                <a href="{{ route('auth.logout') }}" class="btn btn-warning">
                    <i class="bi bi-box-arrow-right"></i> Keluar
                </a>
            </div>
        </div>
    </div>

    {{-- Statistics Cards --}}
    <div class="row mb-3">
        <div class="col-md-4">
            <div class="card border-success">
                <div class="card-body">
                    <h6 class="text-success mb-2">💰 Total Pemasukan</h6>
                    <h3 class="mb-0">Rp {{ number_format($totalIncome, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-danger">
                <div class="card-body">
                    <h6 class="text-danger mb-2">💸 Total Pengeluaran</h6>
                    <h3 class="mb-0">Rp {{ number_format($totalExpense, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-primary">
                <div class="card-body">
                    <h6 class="text-primary mb-2">💵 Saldo</h6>
                    <h3 class="mb-0 {{ $balance >= 0 ? 'text-success' : 'text-danger' }}">
                        Rp {{ number_format($balance, 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>
    </div>
    {{-- Bootstrap Icons --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- Main Content --}}
    <div class="card">
        <div class="card-header d-flex align-items-center">
            <div class="flex-fill">
                <h4 class="mb-0">📊 Daftar Transaksi</h4>
            </div>
            <div>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTransactionModal">
                    <i class="bi bi-plus-lg"></i> Tambah Transaksi
                </button>
            </div>
        </div>
        <div class="card-body">
            {{-- Filters --}}
            <div class="row mb-3">
                <div class="col-md-3">
                    <input type="text" class="form-control" wire:model.live="search" placeholder="🔍 Cari transaksi...">
                </div>
                <div class="col-md-3">
                    <select class="form-select" wire:model.live="filterType">
                        <option value="">Semua Tipe</option>
                        <option value="income">Pemasukan</option>
                        <option value="expense">Pengeluaran</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select" wire:model.live="filterCategory">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}">{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select" wire:model.live="sortBy">
                        <option value="latest">Terbaru</option>
                        <option value="oldest">Terlama</option>
                        <option value="highest">Jumlah Tertinggi</option>
                        <option value="lowest">Jumlah Terendah</option>
                    </select>
                </div>
            </div>

            {{-- Table --}}
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th style="width: 10%;">Tanggal</th>
                            <th style="width: 10%;">Tipe</th>
                            <th style="width: 20%;">Judul</th>
                            <th style="width: 15%;">Jumlah</th>
                            <th style="width: 15%;">Kategori</th>
                            <th style="width: 15%;">Dibuat</th>
                            <th style="width: 10%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions as $key => $transaction)
                            <tr>
                                <td>{{ $transactions->firstItem() + $key }}</td>
                                <td>{{ date('d/m/Y', strtotime($transaction->transaction_date)) }}</td>
                                <td>
                                    @if($transaction->type === 'income')
                                        <span class="badge bg-success">Pemasukan</span>
                                    @else
                                        <span class="badge bg-danger">Pengeluaran</span>
                                    @endif
                                </td>
                                <td>{{ $transaction->title }}</td>
                                <td class="fw-bold {{ $transaction->type === 'income' ? 'text-success' : 'text-danger' }}">
                                    {{ $transaction->type === 'income' ? '+' : '-' }} 
                                    Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                </td>
                                <td>
                                    @if($transaction->category)
                                        <span class="badge bg-secondary">{{ $transaction->category }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <small class="text-muted">{{ date('d/m/Y H:i', strtotime($transaction->created_at)) }}</small>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('app.transactions.detail', ['transaction_id' => $transaction->id]) }}" 
                                           class="btn btn-info" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <button wire:click="prepareEditTransaction({{ $transaction->id }})" 
                                                class="btn btn-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button wire:click="prepareDeleteTransaction({{ $transaction->id }})" 
                                                class="btn btn-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                                        <p class="mt-2">Belum ada transaksi. Mulai tambahkan sekarang!</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-3">
                {{ $transactions->links() }}
            </div>
        </div>
    </div>

    {{-- Modals --}}
    @include('components.modals.transactions.add')
    @include('components.modals.transactions.edit')
    @include('components.modals.transactions.delete')
</div>
