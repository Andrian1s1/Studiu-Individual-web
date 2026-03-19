@extends('layouts.app')

@section('content')

<div class="card">
    <div class="card-body">
        <h2>{{ $articol->titlu }}</h2>
        <p>{{ $articol->continut }}</p>
        <p><strong>Autor:</strong> {{ $articol->autor }}</p>

        <div class="mt-3">
            <a href="{{ route('articole.index') }}" class="btn btn-link">Înapoi</a>

            @auth
                <a href="{{ route('articole.create') }}" class="btn btn-primary">Adaugă articol</a>
            @endauth

            @if(Auth::check() && Auth::user()->is_admin)
                <a href="{{ route('articole.edit', $articol->id) }}" class="btn btn-warning">Editează</a>
                <form action="{{ route('articole.destroy', $articol->id) }}" method="POST" style="display:inline-block; margin-left:8px;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Sigur ștergi acest articol?')">Șterge</button>
                </form>
            @endif
        </div>
    </div>
</div>

@endsection
