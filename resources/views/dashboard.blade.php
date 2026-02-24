@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Dashboard</h2>
    <p>Bine ai venit, {{ auth()->user()->name }}!</p>
    <a href="{{ route('articole.index') }}" class="btn btn-primary">Vezi articole</a>
    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
        @csrf
        <button class="btn btn-link">Logout</button>
    </form>
</div>
@endsection
