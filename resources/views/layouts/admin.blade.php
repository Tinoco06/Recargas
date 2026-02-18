<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin') - {{ config('app.name', 'Control Recargas') }}</title>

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
                    <a href="{{ route('admin.dashboard') }}" class="font-bold text-slate-800">
                        Control Recargas
                    </a>

                    <nav class="hidden md:flex items-center gap-1">
                        @php
                            $tabs = [
                                ['route' => 'admin.dashboard', 'is' => 'admin.dashboard', 'label' => 'Dashboard'],
                                ['route' => 'admin.productos.index', 'is' => 'admin.productos.*', 'label' => 'Productos'],
                                ['route' => 'admin.ventas.index', 'is' => 'admin.ventas.*', 'label' => 'Ventas'],
                                ['route' => 'admin.reportes', 'is' => 'admin.reportes', 'label' => 'Reportes'],
                                ['route' => 'admin.entradas.index', 'is' => 'admin.entradas.*', 'label' => 'Entradas'],
                                ['route' => 'admin.usuarios.index', 'is' => 'admin.usuarios.*', 'label' => 'Usuarios'],
                            ];
                        @endphp

                        @foreach($tabs as $tab)
                            @php $active = request()->routeIs($tab['is']); @endphp
                            <a href="{{ route($tab['route']) }}"
                               class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ $active ? 'bg-slate-100 text-slate-800' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-50' }}">
                                {{ $tab['label'] }}
                            </a>
                        @endforeach
                    </nav>

                    <div class="flex items-center gap-3">
                        <span class="text-sm text-slate-500 hidden sm:inline">{{ Auth::user()->nombre }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-slate-400 hover:text-slate-600 transition-colors" title="Cerrar sesion">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Mobile nav --}}
            <div class="md:hidden border-t border-slate-100">
                <div class="flex overflow-x-auto">
                    @foreach($tabs as $tab)
                        @php $active = request()->routeIs($tab['is']); @endphp
                        <a href="{{ route($tab['route']) }}"
                           class="flex-shrink-0 flex-1 py-2 text-center text-xs font-medium whitespace-nowrap {{ $active ? 'text-emerald-600 border-b-2 border-emerald-500' : 'text-slate-400' }}">
                            {{ $tab['label'] }}
                        </a>
                    @endforeach
                </div>
            </div>
        </header>

        {{-- Main content --}}
        <main class="flex-1 max-w-5xl mx-auto w-full px-4 sm:px-6 py-6">
            @yield('main')
        </main>
    </div>

    @include('partials.toast')
    @include('partials.confirm-modal')
</body>
</html>
