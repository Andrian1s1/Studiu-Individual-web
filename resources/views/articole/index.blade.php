@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('articole.create') }}" class="btn btn-primary">Adaugă articol</a>
    @if(session('success'))
        <div class="alert alert-success mb-0" role="alert">
            {{ session('success') }}
        </div>
    @endif
</div>

@foreach($articole as $articol)
    <div class="card mb-3">
        <div class="card-body">
            <h3 class="card-title">{{ $articol->titlu }}</h3>
            <p class="card-text">{{ $articol->continut }}</p>
            <p class="mb-0"><strong>Autor:</strong> {{ $articol->autor }}</p>

            <div class="mt-3 text-end">
                <a href="{{ route('articole.edit', $articol->id) }}" class="btn btn-warning me-2">Editează</a>

                <a href="{{ route('articole.sterge', $articol->id) }}" class="btn btn-danger" onclick="return confirm('Sigur ștergi acest articol?')">Șterge</a>
            </div>
        </div>
    </div>
@endforeach

@endsection