@extends('layouts.app')

@section('content')

<div class="card">
    <div class="card-body">
        <h3 class="card-title">Editează articol</h3>

        <form action="{{ route('articole.update', $articol->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Titlu</label>
                <input type="text" name="titlu" class="form-control" value="{{ $articol->titlu }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Conținut</label>
                <textarea name="continut" class="form-control" rows="5" required>{{ $articol->continut }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Autor</label>
                <input type="text" name="autor" class="form-control" value="{{ $articol->autor }}" required>
            </div>

            <button type="submit" class="btn btn-primary">Actualizează</button>
            <a href="{{ route('articole.index') }}" class="btn btn-link">Anulează</a>
        </form>
    </div>
</div>

@endsection