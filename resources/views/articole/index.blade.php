@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    @if(Auth::check())
        <a href="{{ route('articole.create') }}" class="btn btn-primary">Adaugă articol</a>
    @endif

    @if(session('success'))
        <div class="alert alert-success mb-0" role="alert">
            {{ session('success') }}
        </div>
    @endif
</div>

@if(!Auth::check())
    <div class="alert alert-info">
        Ești vizitator — poți vizualiza articolele. Autentifică-te pentru a putea adăuga articole.
    </div>
@elseif(Auth::check() && !Auth::user()->is_admin)
    <div class="alert alert-info">
        Ești autentificat — poți adăuga articole. Editarea și ștergerea sunt permise doar administratorilor.
    </div>
@endif

@foreach($articole as $articol)
    <div class="card mb-3">
        <div class="card-body">
            <h3 class="card-title">{{ $articol->titlu }}</h3>
            <p class="card-text">{{ $articol->continut }}</p>
            <p class="mb-0"><strong>Autor:</strong> {{ $articol->autor }}</p>

            <div class="mt-3 text-end">
                <a href="{{ route('articole.show', $articol->id) }}" class="btn btn-secondary me-2">Vizualizează</a>
                @if(Auth::check() && Auth::user()->is_admin)
                    <a href="{{ route('articole.edit', $articol->id) }}" class="btn btn-warning me-2">Editează</a>

                    <form action="{{ route('articole.destroy', $articol->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Sigur ștergi acest articol?')">Șterge</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
@endforeach

@endsection