<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'TAM') }} - @yield('title')</title>
    @stack('meta')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800;900&family=Roboto:wght@300;400;500;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/base.css') }}?v={{ @filemtime(public_path('assets/css/base.css')) }}">
    <link rel="stylesheet" href="{{ asset('assets/css/header.css') }}?v={{ @filemtime(public_path('assets/css/header.css')) }}">
    <link rel="stylesheet" href="{{ asset('assets/css/footer.css') }}?v={{ @filemtime(public_path('assets/css/footer.css')) }}">
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}?v={{ @filemtime(public_path('assets/css/main.css')) }}">
    @stack('styles')
</head>
<body data-comparator-url="{{ route('comparador') }}" @if(auth()->check()) data-user-id="{{ auth()->id() }}" data-user-name="{{ auth()->user()->name }}" data-is-logged-in="true" @else data-is-logged-in="false" @endif>
    @include('partials.header')

    <main class="page-content">
        @yield('content')
    </main>

    @include('partials.footer')

    <script>
        (function(){
            try {
                var isLogged = document.body.dataset.isLoggedIn === 'true';
                var uid = document.body.dataset.userId || null;
                var uname = document.body.dataset.userName || null;
                if (isLogged && uid) {
                    localStorage.setItem('userId', uid);
                    if (uname) localStorage.setItem('userName', uname);
                }
            } catch (e) { /* ignore */ }
        })();
    </script>

    <script src="{{ asset('assets/js/main.js') }}?v={{ @filemtime(public_path('assets/js/main.js')) }}"></script>
    @stack('scripts')
</body>
</html>
