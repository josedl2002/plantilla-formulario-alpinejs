<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', config('app.name', 'Diagnóstico Transporte'))</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600" rel="stylesheet" />
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    @vite(['resources/css/app.css'])
    
    @stack('styles')
</head>
<body class="bg-white text-text d-flex flex-column min-vh-100 font-sans" 
      style="background-image: url('{{ asset('storage/images/fondo.png') }}'); 
             background-size: cover; 
             background-position: center; 
             background-repeat: no-repeat;
             background-attachment: fixed;">

    <header class="bg-white text-dark border-bottom border-light py-2 py-md-3">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <a href="{{ route('diagnostic.create') }}" class="text-decoration-none d-flex align-items-center">
                    <img src="{{ asset('storage/images/logo.png') }}" alt="Logo Ministerio" class="img-fluid" style="max-width: 260px;">
                </a>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('diagnostic.create') }}" class="text-decoration-none d-flex align-items-center">
                        <img src="{{ asset('storage/images/logo2.png') }}" alt="Logo Gran Misión Transporte" class="img-fluid" style="max-width: 120px;">
                    </a>
                    @auth
                        @unless(request()->routeIs('diagnostic.*'))
                            <form method="POST" action="{{ route('logout') }}" class="m-0">
                                @csrf
                                <button type="submit"
                                        class="btn btn-primary btn-sm d-flex align-items-center gap-1 px-3"
                                        title="Cerrar sesión"
                                        onmouseover="this.style.opacity='0.85'"
                                        onmouseout="this.style.opacity='1'">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M4.5 1A1.5 1.5 0 0 0 3 2.5v11A1.5 1.5 0 0 0 4.5 15h7a1.5 1.5 0 0 0 1.5-1.5v-11A1.5 1.5 0 0 0 11.5 1h-7zm0 1h7a.5.5 0 0 1 .5.5v11a.5.5 0 0 1-.5.5h-7a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5z"/>
                                        <path d="M6.5 7.5a.5.5 0 0 0 0 1h4.793l-1.147 1.146a.5.5 0 0 0 .708.708l2-2a.5.5 0 0 0 0-.708l-2-2a.5.5 0 0 0-.708.708L11.293 7.5H6.5z"/>
                                    </svg>
                                    Cerrar Sesión
                                </button>
                            </form>
                        @endunless
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <main class="flex-grow-1 py-3 py-md-2">
        <div class="container" style="background-color: rgba(255, 255, 255, 0.75); border-radius: 12px; padding: 1.5rem;">
            @if(session('error'))
                <div class="alert alert-danger border-0 shadow-sm d-flex align-items-center gap-2 mb-4" role="status">
                    <span>⚠️</span><span>{{ session('error') }}</span>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert border-warning-subtle bg-warning-subtle text-warning-emphasis border-0 shadow-sm mb-4" role="alert">
                    <ul class="mb-0 ps-3 small">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="bg-surface border-top border-border py-4 mt-auto">
        <div class="container text-center">
            <p class="text-text-muted small mb-0">
                &copy; {{ date('Y') }} · Plataforma de Diagnóstico Sector Transporte
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    @vite(['resources/js/app.js'])
    @stack('scripts')
</body>
</html>
