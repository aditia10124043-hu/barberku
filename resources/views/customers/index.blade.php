@extends('layouts.sharpcut')

@section('title', 'Pelanggan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Daftar Pelanggan</h3>
    @if (auth()->user()->role === 'admin')
        <a href="{{ route('customers.create') }}" class="btn btn-primary">+ Tambah Pelanggan</a>
    @endif
</div>

<form method="GET" action="{{ route('customers.index') }}" class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text" name="q" value="{{ request('q') }}"
               class="form-control" placeholder="Cari nama atau telepon">
    </div>
    <div class="col-auto">
        <button class="btn btn-outline-secondary">Cari</button>
    </div>
</form>

<table class="table table-bordered table-striped bg-white">
    <thead>
        <tr>
            <th style="width:60px">#</th>
            <th>Nama</th>
            <th>Telepon</th>
            @if (auth()->user()->role === 'admin')
                <th style="width:160px">Aksi</th>
            @endif
        </tr>
    </thead>
    <tbody>
        @forelse ($customers as $customer)
            <tr>
                <td>{{ $customers->firstItem() + $loop->index }}</td>
                <td>{{ $customer->name }}</td>
                <td>{{ $customer->phone }}</td>
                @if (auth()->user()->role === 'admin')
                    <td>
                        <a href="{{ route('customers.edit', $customer) }}" class="btn btn-sm btn-warning">Ubah</a>
                        <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin hapus pelanggan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                @endif
            </tr>
        @empty
            <tr>
                <td colspan="{{ auth()->user()->role === 'admin' ? 4 : 3 }}" class="text-center">Belum ada data.</td>
            </tr>
        @endforelse
    </tbody>
</table>

{{ $customers->links() }}
@endsection