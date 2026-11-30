@extends('layouts.sharpcut')

@section('title', 'Ubah Pelanggan')

@section('content')
<h3 class="mb-3">Ubah Pelanggan</h3>

<form action="{{ route('customers.update', $customer) }}" method="POST">
    @csrf
    @method('PUT')
    @include('customers._form')
    <button type="submit" class="btn btn-primary">Perbarui</button>
    <a href="{{ route('customers.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection