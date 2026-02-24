@extends('layouts.app')

@section('content')

<div class="card">
    <div class="card-body">
        <h3 class="card-title">Adaugă articol</h3>

        <form action="{{ route('articole.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Titlu</label>
                <input type="text" name="titlu" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Conținut</label>
                <textarea name="continut" class="form-control" rows="5" required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Autor</label>
                <input type="text" name="autor" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-success">Salvează</button>
            <a href="{{ route('articole.index') }}" class="btn btn-link">Anulează</a>
        </form>
    </div>
 </div>

@endsection