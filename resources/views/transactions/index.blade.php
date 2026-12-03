@extends('layouts.sharpcut')

@section('title', 'Riwayat Transaksi')

@section('content')
    @php
        $methods = [
            'cash' => 'Tunai',
            'qris' => 'QRIS',
            'transfer' => 'Transfer (Lama)',
        ];
    @endphp

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Riwayat Transaksi</h4>
            <p class="text-muted mb-0">Daftar seluruh transaksi SharpCut POS.</p>
        </div>

        <a href="{{ route('transactions.create') }}" class="btn btn-dark">
            Transaksi Baru
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <form action="{{ route('transactions.index') }}" method="GET">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Cari transaksi</label>
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            value="{{ request('search') }}"
                            placeholder="Nomor invoice atau nama pelanggan"
                        >
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Pembayaran</label>
                        <select name="payment_method" class="form-select">
                            <option value="">Semua metode</option>
                            <option value="cash" @selected(request('payment_method') === 'cash')>
                                Tunai
                            </option>
                            <option value="qris" @selected(request('payment_method') === 'qris')>
                                QRIS
                            </option>
                            <option value="transfer" @selected(request('payment_method') === 'transfer')>
                                Transfer (Lama)
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">Semua status</option>
                            <option value="completed" @selected(request('status') === 'completed')>
                                Selesai
                            </option>
                            <option value="cancelled" @selected(request('status') === 'cancelled')>
                                Dibatalkan
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Dari tanggal</label>
                        <input
                            type="date"
                            name="date_from"
                            class="form-control"
                            value="{{ request('date_from') }}"
                        >
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Sampai tanggal</label>
                        <input
                            type="date"
                            name="date_to"
                            class="form-control"
                            value="{{ request('date_to') }}"
                        >
                    </div>

                    <div class="col-12 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            Terapkan Filter
                        </button>

                        <a href="{{ route('transactions.index') }}"
                           class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No. Invoice</th>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            <th>Kasir</th>
                            <th>Pembayaran</th>
                            <th class="text-end">Total</th>
                            <th>Status</th>
                            <th style="min-width: 150px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($transactions as $transaction)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $transaction->invoice_no }}
                                </td>

                                <td>
                                    {{ ($transaction->paid_at ?? $transaction->created_at)->format('d/m/Y H:i') }}
                                </td>

                                <td>
                                    {{ $transaction->customer->name ?? 'Walk-in (Lama)' }}
                                </td>

                                <td>
                                    {{ $transaction->user->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $methods[$transaction->payment_method] ?? $transaction->payment_method }}
                                </td>

                                <td class="text-end">
                                    Rp {{ number_format($transaction->total, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if ($transaction->status === 'cancelled')
                                        <span class="badge bg-danger">Dibatalkan</span>
                                    @else
                                        <span class="badge bg-success">Selesai</span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('transactions.show', $transaction) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        Detail
                                    </a>

                                    @if (auth()->user()->role === 'admin' && $transaction->status !== 'cancelled')
                                        <details class="mt-2">
                                            <summary class="text-danger small" style="cursor:pointer">
                                                Batalkan transaksi
                                            </summary>

                                            <form
                                                action="{{ route('transactions.cancel', $transaction) }}"
                                                method="POST"
                                                class="mt-2"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <textarea
                                                    name="cancellation_reason"
                                                    class="form-control form-control-sm mb-2"
                                                    rows="2"
                                                    minlength="5"
                                                    maxlength="1000"
                                                    placeholder="Alasan pembatalan..."
                                                    required
                                                ></textarea>

                                                <button type="submit"
                                                        class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Yakin ingin membatalkan transaksi ini?')">
                                                    Konfirmasi
                                                </button>
                                            </form>
                                        </details>
                                    @endif
                                </td>
                            </tr>

                            @if ($transaction->status === 'cancelled')
                                <tr class="table-light">
                                    <td colspan="8">
                                        <small class="text-danger">
                                            Alasan pembatalan:
                                            {{ $transaction->cancellation_reason ?? '-' }}
                                        </small>
                                    </td>
                                </tr>
                            @endif
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Tidak ada transaksi yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $transactions->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection