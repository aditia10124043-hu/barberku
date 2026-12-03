@extends('layouts.sharpcut')

@section('title', 'Laporan')

@section('content')
    @php($methods = ['cash' => 'Tunai', 'qris' => 'QRIS', 'transfer' => 'Transfer'])
    @php($rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.'))

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Laporan Penjualan</h3>
        <button type="button" class="btn btn-outline-secondary d-print-none" onclick="window.print()">Cetak</button>
    </div>

    <form method="GET" action="{{ route('reports.index') }}" class="row g-2 mb-4 d-print-none">
        <div class="col-md-3">
            <label class="form-label small mb-0">Dari tanggal</label>
            <input type="date" name="from" value="{{ $from }}" class="form-control">
        </div>
        <div class="col-md-3">
            <label class="form-label small mb-0">Sampai tanggal</label>
            <input type="date" name="to" value="{{ $to }}" class="form-control">
        </div>
        <div class="col-auto d-flex align-items-end">
            <button class="btn btn-primary">Tampilkan</button>
        </div>
    </form>

    <p class="text-muted">Periode: {{ \Carbon\Carbon::parse($from)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($to)->format('d/m/Y') }}</p>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm"><div class="card-body">
                <div class="text-muted small">Total pendapatan</div>
                <div class="fs-4 fw-bold">{{ $rp($totalOmzet) }}</div>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm"><div class="card-body">
                <div class="text-muted small">Jumlah transaksi</div>
                <div class="fs-4 fw-bold">{{ $jumlahTransaksi }}</div>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm"><div class="card-body">
                <div class="text-muted small">Rata-rata per transaksi</div>
                <div class="fs-4 fw-bold">{{ $rp($rataRata) }}</div>
            </div></div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <h5>Per metode bayar</h5>
            <table class="table table-bordered bg-white">
                <thead>
                    <tr>
                        <th>Metode</th>
                        <th class="text-center">Transaksi</th>
                        <th class="text-end">Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($perMetode as $row)
                        <tr>
                            <td>{{ $methods[$row->payment_method] ?? $row->payment_method }}</td>
                            <td class="text-center">{{ $row->jumlah }}</td>
                            <td class="text-end">{{ $rp($row->omzet) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="col-lg-6">
            <h5>Per barber</h5>
            <table class="table table-bordered bg-white">
                <thead>
                    <tr>
                        <th>Barber</th>
                        <th class="text-center">Layanan dikerjakan</th>
                        <th class="text-end">Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($perBarber as $row)
                        <tr>
                            <td>{{ $row->name }}</td>
                            <td class="text-center">{{ $row->total_qty }}</td>
                            <td class="text-end">{{ $rp($row->omzet) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="col-lg-6">
            <h5>Layanan terlaris</h5>
            <table class="table table-bordered bg-white">
                <thead>
                    <tr>
                        <th>Layanan</th>
                        <th class="text-center">Terjual</th>
                        <th class="text-end">Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($perLayanan as $row)
                        <tr>
                            <td>{{ $row->name }}</td>
                            <td class="text-center">{{ $row->total_qty }}</td>
                            <td class="text-end">{{ $rp($row->omzet) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="col-lg-6">
            <h5>Per hari</h5>
            <table class="table table-bordered bg-white">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th class="text-center">Transaksi</th>
                        <th class="text-end">Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($perHari as $row)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y') }}</td>
                            <td class="text-center">{{ $row->jumlah }}</td>
                            <td class="text-end">{{ $rp($row->omzet) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection