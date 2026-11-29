@extends('layouts.sharpcut')

@section('title', 'Barber')

@section('content')
    @php($isAdmin = Auth::user()->role === 'admin')

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Daftar Barber</h3>
        @if ($isAdmin)
            <a href="{{ route('barbers.create') }}" class="btn btn-dark">+ Tambah Barber</a>
        @endif
    </div>

    <form method="GET" action="{{ route('barbers.index') }}" class="row g-2 mb-3">
        <div class="col-md-4">
            <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Cari nama atau telepon...">
        </div>
        <div class="col-auto">
            <button class="btn btn-outline-dark">Cari</button>
            @if ($search !== '')
                <a href="{{ route('barbers.index') }}" class="btn btn-link">Reset</a>
            @endif
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:60px">No</th>
                        <th>Nama Barber</th>
                        <th>Telepon</th>
                        <th class="text-center">Status</th>
                        @if ($isAdmin) <th class="text-end" style="width:290px">Aksi</th> @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($barbers as $barber)
                        <tr>
                            <td>{{ $barbers->firstItem() + $loop->index }}</td>
                            <td>{{ $barber->name }}</td>
                            <td>{{ $barber->phone ?: '-' }}</td>
                            <td class="text-center">
                                @if ($barber->is_active)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                            @if ($isAdmin)
                                <td class="text-end">
                                    <a href="{{ route('barbers.edit', $barber) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                                    <form action="{{ route('barbers.toggle', $barber) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-sm btn-outline-warning">
                                            {{ $barber->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                    <form action="{{ route('barbers.destroy', $barber) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Hapus barber {{ e($barber->name) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isAdmin ? 5 : 4 }}" class="text-center text-muted py-4">Belum ada data barber.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $barbers->links('pagination::bootstrap-5') }}
    </div>
@endsection
