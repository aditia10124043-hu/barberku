@extends('layouts.sharpcut')

@section('title', 'Dashboard')

@section('content')
    <h3 class="mb-1">Halo, {{ Auth::user()->name }}</h3>
    <p class="text-muted">Anda login sebagai <strong>{{ Auth::user()->role }}</strong>.</p>

    <div class="row g-3">
        @foreach ([
            ['Layanan', $stats['services']],
            ['Barber', $stats['barbers']],
            ['Pelanggan', $stats['customers']],
            ['Transaksi hari ini', $stats['transactions_today']],
        ] as [$label, $value])
            <div class="col-6 col-md-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small">{{ $label }}</div>
                        <div class="fs-2 fw-bold">{{ $value }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
