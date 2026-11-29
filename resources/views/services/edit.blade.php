@extends('layouts.sharpcut')

@section('title', 'Ubah Layanan')

@section('content')
    <h3 class="mb-3">Ubah Layanan</h3>
    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('services.update', $service) }}" method="POST">
                @method('PUT')
                @include('services._form')
            </form>
        </div>
    </div>
@endsection
