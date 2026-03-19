@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Autentificare</h2>
    <form method="POST" action="{{ route('login.post') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required autofocus>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Parolă</label>
            <input id="password" type="password" class="form-control" name="password" required>
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="remember" name="remember">
            <label class="form-check-label" for="remember">Ţine-mă minte</label>
        </div>

        <button type="submit" class="btn btn-primary">Autentificare</button>
        <a href="{{ route('register') }}" class="btn btn-link">Înregistrare</a>
    </form>
</div>
@endsection
