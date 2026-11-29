@extends('layouts.sharpcut')

@section('title', 'Tambah Barber')

@section('content')
    <h3 class="mb-3">Tambah Barber</h3>
    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('barbers.store') }}" method="POST">
                @include('barbers._form')
            </form>
        </div>
    </div>
@endsection
