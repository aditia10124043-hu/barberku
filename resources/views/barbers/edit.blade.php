@extends('layouts.sharpcut')

@section('title', 'Ubah Barber')

@section('content')
    <h3 class="mb-3">Ubah Barber</h3>
    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('barbers.update', $barber) }}" method="POST">
                @method('PUT')
                @include('barbers._form')
            </form>
        </div>
    </div>
@endsection
