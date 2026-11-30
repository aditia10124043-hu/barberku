@extends('layouts.sharpcut')

@section('title', 'Struk ' . $transaction->invoice_no)

@section('content')
    @php($methods = ['cash' => 'Tunai', 'qris' => 'QRIS', 'transfer' => 'Transfer'])

    <div class="card shadow-sm mx-auto" style="max-width: 640px;">
        <div class="card-body">
            <div class="text-center mb-3">
                <h4 class="mb-0">SharpCut POS</h4>
                <div class="text-muted small">Struk pembayaran</div>
            </div>

            <table class="table table-sm table-borderless mb-3">
                <tr><td class="text-muted" style="width:140px">No. invoice</td><td>{{ $transaction->invoice_no }}</td></tr>
                <tr><td class="text-muted">Tanggal</td><td>{{ ($transaction->paid_at ?? $transaction->created_at)->format('d/m/Y H:i') }}</td></tr>
                <tr><td class="text-muted">Kasir</td><td>{{ $transaction->user->name }}</td></tr>
                <tr><td class="text-muted">Pelanggan</td><td>{{ $transaction->customer->name ?? 'Walk-in' }}</td></tr>
                <tr><td class="text-muted">Metode bayar</td><td>{{ $methods[$transaction->payment_method] ?? $transaction->payment_method }}</td></tr>
            </table>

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
                            <td>{{ $item->service->name }}</td>
                            <td>{{ $item->barber->name }}</td>
                            <td class="text-center">{{ $item->qty }}</td>
                            <td class="text-end">{{ number_format($item->price, 0, ',', '.') }}</td>
                            <td class="text-end">{{ number_format($item->price * $item->qty, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4" class="text-end">Total</th>
                        <th class="text-end">Rp {{ number_format($transaction->total, 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>

            <div class="d-flex gap-2 d-print-none">
                <a href="{{ route('transactions.create') }}" class="btn btn-dark">Transaksi baru</a>
                <button type="button" class="btn btn-outline-secondary" onclick="window.print()">Cetak</button>
            </div>
        </div>
    </div>
@endsection
