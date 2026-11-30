@extends('layouts.sharpcut')

@section('title', 'Tambah Pelanggan')

@section('content')
<h3 class="mb-3">Tambah Pelanggan</h3>

<form action="{{ route('customers.store') }}" method="POST">
    @csrf
    @include('customers._form')
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('customers.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection