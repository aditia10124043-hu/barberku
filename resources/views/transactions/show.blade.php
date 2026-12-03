@extends('layouts.sharpcut')

@section('title', 'Struk ' . $transaction->invoice_no)

@section('content')
    @php
        $methods = [
            'cash' => 'Tunai',
            'qris' => 'QRIS',
            'transfer' => 'Transfer (Lama)',
        ];
    @endphp

    <div class="card shadow-sm mx-auto" style="max-width: 700px;">
        <div class="card-body">

            <div class="text-center mb-3">
                <h4 class="mb-0">SharpCut POS</h4>
                <div class="text-muted small">Detail transaksi</div>
            </div>

            @if (session('success'))
                <div class="alert alert-success d-print-none">
                    {{ session('success') }}
                </div>
            @endif

            @if ($transaction->status === 'cancelled')
                <div class="alert alert-danger">
                    <strong>TRANSAKSI DIBATALKAN</strong>
                    <div>
                        Alasan: {{ $transaction->cancellation_reason }}
                    </div>
                    <div>
                        Oleh: {{ $transaction->cancelledBy->name ?? '-' }}
                    </div>
                    <div>
                        Tanggal:
                        {{ $transaction->cancelled_at?->format('d/m/Y H:i') ?? '-' }}
                    </div>
                </div>
            @else
                <div class="alert alert-success">
                    Status: Transaksi selesai
                </div>
            @endif

            <table class="table table-sm table-borderless mb-3">
                <tr>
                    <td class="text-muted" style="width:140px">No. invoice</td>
                    <td>{{ $transaction->invoice_no }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Tanggal</td>
                    <td>{{ ($transaction->paid_at ?? $transaction->created_at)->format('d/m/Y H:i') }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Kasir</td>
                    <td>{{ $transaction->user->name ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Pelanggan</td>
                    <td>{{ $transaction->customer->name ?? 'Walk-in (Lama)' }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Metode bayar</td>
                    <td>{{ $methods[$transaction->payment_method] ?? $transaction->payment_method }}</td>
                </tr>
            </table>

            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Layanan</th>
                            <th>Barber</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Harga</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($transaction->items as $item)
                            <tr>
                                <td>
                                    {{ $item->service_name_snapshot ?? $item->service->name }}
                                </td>
                                <td>{{ $item->barber->name }}</td>
                                <td class="text-center">{{ $item->qty }}</td>
                                <td class="text-end">
                                    Rp {{ number_format($item->price, 0, ',', '.') }}
                                </td>
                                <td class="text-end">
                                    Rp {{ number_format($item->price * $item->qty, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-end">Total</th>
                            <th class="text-end">
                                Rp {{ number_format($transaction->total, 0, ',', '.') }}
                            </th>
                        </tr>
                        <tr>
                            <td colspan="4" class="text-end">Dibayar</td>
                            <td class="text-end">
                                Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4" class="text-end">Kembalian</td>
                            <td class="text-end">
                                Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            @if ($transaction->haircut_notes)
                <div class="border rounded p-3 mb-3">
                    <strong>Catatan potongan rambut</strong>
                    <p class="mb-0">{{ $transaction->haircut_notes }}</p>
                </div>
            @endif

            <div class="d-flex gap-2 d-print-none">
                <a href="{{ route('transactions.index') }}"
                   class="btn btn-outline-secondary">
                    Riwayat transaksi
                </a>

                <a href="{{ route('transactions.create') }}"
                   class="btn btn-dark">
                    Transaksi baru
                </a>

                <button type="button"
                        class="btn btn-outline-primary"
                        onclick="window.print()">
                    Cetak
                </button>
            </div>
        </div>
    </div>
@endsection