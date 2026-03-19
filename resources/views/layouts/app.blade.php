<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Blog CMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <header style="padding:10px; border-bottom:1px solid #ccc;">
        <h1 style="display:inline-block; margin:0;">Blog Specializat</h1>
        <nav style="float:right;">
                @auth
                        <a href="{{ route('dashboard') }}">Panou</a>
                        <a href="{{ route('articole.create') }}" style="margin-left:10px;">Adaugă articol</a>
                        <form action="{{ route('logout') }}" method="POST" style="display:inline;margin-left:10px;">
                            @csrf
                            <button style="background:none;border:none;color:#007bff;cursor:pointer;">Deconectare</button>
                        </form>
                    @else
                        <a href="{{ route('articole.index') }}">Vizualizează articole</a>
                        <a href="{{ route('login') }}" style="margin-left:10px;">Autentificare</a>
                        <a href="{{ route('register') }}" style="margin-left:10px;">Înregistrare</a>
                    @endauth
        </nav>
    </header>
    <div class="container mt-4">
        @yield('content')
    </div>

    <footer class="text-center text-muted my-4">
        {{ url()->current() }}
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>