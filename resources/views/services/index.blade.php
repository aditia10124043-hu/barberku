@extends('layouts.sharpcut')

@section('title', 'Layanan')

@section('content')
    @php($isAdmin = Auth::user()->role === 'admin')

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Daftar Layanan</h3>
        @if ($isAdmin)
            <a href="{{ route('services.create') }}" class="btn btn-dark">+ Tambah Layanan</a>
        @endif
    </div>

    <form method="GET" action="{{ route('services.index') }}" class="row g-2 mb-3">
        <div class="col-md-4">
            <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Cari nama layanan...">
        </div>
        <div class="col-auto">
            <button class="btn btn-outline-dark">Cari</button>
            @if ($search !== '')
                <a href="{{ route('services.index') }}" class="btn btn-link">Reset</a>
            @endif
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:60px">No</th>
                        <th>Nama Layanan</th>
                        <th class="text-end">Harga</th>
                        <th class="text-center">Durasi</th>
                        @if ($isAdmin) <th class="text-end" style="width:170px">Aksi</th> @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($services as $service)
                        <tr>
                            <td>{{ $services->firstItem() + $loop->index }}</td>
                            <td>{{ $service->name }}</td>
                            <td class="text-end">Rp {{ number_format($service->price, 0, ',', '.') }}</td>
                            <td class="text-center">{{ $service->duration_minutes }} menit</td>
                            @if ($isAdmin)
                                <td class="text-end">
                                    <a href="{{ route('services.edit', $service) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                                    <form action="{{ route('services.destroy', $service) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Hapus layanan {{ e($service->name) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isAdmin ? 5 : 4 }}" class="text-center text-muted py-4">Belum ada data layanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $services->links('pagination::bootstrap-5') }}
    </div>
@endsection
