<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Vendedor') - {{ config('app.name', 'Control Recargas') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-50">
    <div class="min-h-screen flex flex-col">
        {{-- Top navigation --}}
        <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
            <div class="max-w-5xl mx-auto px-4 sm:px-6">
                <div class="flex items-center justify-between h-16">
                    <a href="{{ route('vendedor.dashboard') }}" class="font-bold text-slate-800">
                        Control Recargas
                    </a>

                    <nav class="hidden sm:flex items-center gap-1">
                        <a href="{{ route('vendedor.dashboard') }}"
                           class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('vendedor.dashboard') ? 'bg-slate-100 text-slate-800' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-50' }}">
                            Inicio
                        </a>
                        <a href="{{ route('vendedor.ventas.create') }}"
                           class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('vendedor.ventas.create', 'vendedor.ventas.productos', 'vendedor.ventas.confirmar') ? 'bg-emerald-500 text-white' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-50' }}">
                            Nueva Venta
                        </a>
                        <a href="{{ route('vendedor.ventas.index') }}"
                           class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('vendedor.ventas.index') ? 'bg-slate-100 text-slate-800' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-50' }}">
                            Mis Ventas
                        </a>
                        <a href="{{ route('vendedor.entradas.create') }}"
                           class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('vendedor.entradas.*') ? 'bg-slate-100 text-slate-800' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-50' }}">
                            Saldo
                        </a>
                    </nav>

                    <div class="flex items-center gap-3">
                        <span class="text-sm text-slate-500 hidden sm:inline">{{ Auth::user()->nombre }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-slate-400 hover:text-slate-600 transition-colors" title="Cerrar sesión">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Mobile bottom nav --}}
            <div class="sm:hidden border-t border-slate-100">
                <div class="flex">
                    <a href="{{ route('vendedor.dashboard') }}"
                       class="flex-1 py-2 text-center text-xs font-medium {{ request()->routeIs('vendedor.dashboard') ? 'text-emerald-600 border-b-2 border-emerald-500' : 'text-slate-400' }}">
                        Inicio
                    </a>
                    <a href="{{ route('vendedor.ventas.create') }}"
                       class="flex-1 py-2 text-center text-xs font-medium {{ request()->routeIs('vendedor.ventas.create', 'vendedor.ventas.productos', 'vendedor.ventas.confirmar') ? 'text-emerald-600 border-b-2 border-emerald-500' : 'text-slate-400' }}">
                        Vender
                    </a>
                    <a href="{{ route('vendedor.ventas.index') }}"
                       class="flex-1 py-2 text-center text-xs font-medium {{ request()->routeIs('vendedor.ventas.index') ? 'text-emerald-600 border-b-2 border-emerald-500' : 'text-slate-400' }}">
                        Ventas
                    </a>
                    <a href="{{ route('vendedor.entradas.create') }}"
                       class="flex-1 py-2 text-center text-xs font-medium {{ request()->routeIs('vendedor.entradas.*') ? 'text-emerald-600 border-b-2 border-emerald-500' : 'text-slate-400' }}">
                        Saldo
                    </a>
                </div>
            </div>
        </header>

        {{-- Main content --}}
        <main class="flex-1 max-w-5xl mx-auto w-full px-4 sm:px-6 py-6">
            @yield('main')
        </main>
    </div>

    @include('partials.toast')
</body>
</html>
