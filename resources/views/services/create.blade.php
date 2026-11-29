@extends('layouts.sharpcut')

@section('title', 'Tambah Layanan')

@section('content')
    <h3 class="mb-3">Tambah Layanan</h3>
    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('services.store') }}" method="POST">
                @include('services._form')
            </form>
        </div>
    </div>
@endsection
