{{-- resources/views/components/layouts/authenticated.blade.php --}}

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'Pantallas') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#f5f3ef] text-gray-900 antialiased">
    <div class="min-h-screen flex">

        {{-- Sidebar desktop --}}
        <aside class="hidden lg:flex lg:w-72 lg:flex-col bg-[#1f2024] text-white border-r border-white/10">
            <div class="h-20 flex items-center px-6 border-b border-white/10">
                <a href="{{ Route::has('dashboard') ? route('dashboard') : url('/') }}" class="flex items-center gap-3">
                    <div class="h-11 w-11 rounded-2xl bg-[#9a7440] flex items-center justify-center font-bold text-white">
                        P
                    </div>

                    <div>
                        <p class="text-sm uppercase tracking-[0.25em] text-[#bfb8a0]">
                            Pantallas
                        </p>
                        <h1 class="text-lg font-bold leading-tight">
                            Admin Panel
                        </h1>
                    </div>
                </a>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-2">
                @if(Route::has('dashboard'))
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-semibold transition
                       {{ request()->routeIs('dashboard') ? 'bg-[#9a7440] text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                        <span>Inicio</span>
                    </a>
                @endif

                @if(Route::has('admin.ads.index'))
                    <a href="{{ route('admin.ads.index') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-semibold transition
                       {{ request()->routeIs('admin.ads.index') ? 'bg-[#9a7440] text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                        <span>Colecciones</span>
                    </a>
                @endif

                @if(Route::has('admin.ads.create'))
                    <a href="{{ route('admin.ads.create') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-semibold transition
                       {{ request()->routeIs('admin.ads.create') ? 'bg-[#9a7440] text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                        <span>Crear publicidad</span>
                    </a>
                @endif
            </nav>

            <div class="p-4 border-t border-white/10">
                <div class="rounded-3xl bg-white/10 p-4">
                    <p class="text-sm font-semibold">
                        {{ auth()->user()->name ?? 'Administrador' }}
                    </p>
                    <p class="text-xs text-white/60 mt-1">
                        {{ auth()->user()->email ?? 'admin@example.com' }}
                    </p>
                </div>

                @if(Route::has('logout'))
                    <form method="POST" action="{{ route('logout') }}" class="mt-3">
                        @csrf

                        <button type="submit"
                                class="w-full px-4 py-3 rounded-2xl bg-white/10 text-sm font-semibold text-white hover:bg-red-500 transition">
                            Cerrar sesión
                        </button>
                    </form>
                @endif
            </div>
        </aside>

        {{-- Main --}}
        <div class="flex-1 min-w-0">

            {{-- Header --}}
            <header class="sticky top-0 z-40 bg-white/80 backdrop-blur-xl border-b border-gray-200">
                <div class="h-20 px-4 sm:px-6 lg:px-8 flex items-center justify-between">
                    <div>
                        <p class="text-xs uppercase tracking-[0.25em] text-[#9a7440] font-bold">
                            Dashboard
                        </p>
                        <h2 class="text-xl font-bold text-[#1f2024]">
                            Panel de administración
                        </h2>
                    </div>

                    <button type="button"
                            id="mobileMenuButton"
                            class="lg:hidden inline-flex items-center justify-center h-11 w-11 rounded-2xl bg-[#1f2024] text-white">
                        ☰
                    </button>

                    <div class="hidden lg:flex items-center gap-3">
                        <span class="text-sm text-gray-500">
                            {{ now()->format('d/m/Y') }}
                        </span>

                        <div class="h-11 w-11 rounded-2xl bg-[#9a7440] text-white flex items-center justify-center font-bold">
                            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                        </div>
                    </div>
                </div>

                {{-- Mobile menu --}}
                <div id="mobileMenu" class="hidden lg:hidden border-t border-gray-200 bg-white px-4 py-4 space-y-2">
                    @if(Route::has('dashboard'))
                        <a href="{{ route('dashboard') }}"
                           class="block px-4 py-3 rounded-2xl text-sm font-semibold
                           {{ request()->routeIs('dashboard') ? 'bg-[#9a7440] text-white' : 'bg-gray-100 text-gray-700' }}">
                            Inicio
                        </a>
                    @endif

                    @if(Route::has('admin.ads.index'))
                        <a href="{{ route('admin.ads.index') }}"
                           class="block px-4 py-3 rounded-2xl text-sm font-semibold
                           {{ request()->routeIs('admin.ads.index') ? 'bg-[#9a7440] text-white' : 'bg-gray-100 text-gray-700' }}">
                            Colecciones
                        </a>
                    @endif

                    @if(Route::has('admin.ads.create'))
                        <a href="{{ route('admin.ads.create') }}"
                           class="block px-4 py-3 rounded-2xl text-sm font-semibold
                           {{ request()->routeIs('admin.ads.create') ? 'bg-[#9a7440] text-white' : 'bg-gray-100 text-gray-700' }}">
                            Crear publicidad
                        </a>
                    @endif

                    @if(Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button type="submit"
                                    class="w-full text-left px-4 py-3 rounded-2xl text-sm font-semibold bg-red-50 text-red-600">
                                Cerrar sesión
                            </button>
                        </form>
                    @endif
                </div>
            </header>

            {{-- Page content --}}
            <main class="px-4 sm:px-6 lg:px-8 py-8">
                {{ $slot }}
            </main>
        </div>
    </div>

    <script>
        const mobileMenuButton = document.getElementById('mobileMenuButton');
        const mobileMenu = document.getElementById('mobileMenu');

        if (mobileMenuButton && mobileMenu) {
            mobileMenuButton.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }
    </script>

    @stack('scripts')
</body>
</html>