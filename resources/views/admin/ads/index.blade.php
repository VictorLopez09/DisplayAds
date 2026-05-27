<x-layouts.authenticated>
    <div class="min-h-screen bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

            {{-- Header --}}
            <div class="relative overflow-hidden rounded-[2rem] bg-[#1f2024] shadow-xl mb-8">
                <div class="absolute inset-0 bg-gradient-to-br from-[#9a7440]/30 via-transparent to-black/40"></div>
                <div class="absolute -top-24 -right-24 w-72 h-72 bg-[#9a7440]/30 rounded-full blur-3xl"></div>

                <div class="relative p-6 sm:p-8 lg:p-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                    <div>
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/10 text-white/80 text-xs font-semibold uppercase tracking-[0.25em] mb-4">
                            <span class="w-2 h-2 rounded-full bg-[#c9a46a]"></span>
                            Publicidad
                        </div>

                        <h1 class="text-3xl sm:text-4xl font-bold text-white">
                            Colecciones de publicidad
                        </h1>

                        <p class="mt-3 max-w-2xl text-sm sm:text-base text-white/70">
                            Administra tus pantallas, carruseles de imágenes, videos y contenido programado por colección.
                        </p>
                    </div>

                    <a
                        href="{{ route('admin.ads.create') }}"
                        class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-2xl bg-white text-[#1f2024] font-bold shadow-lg shadow-black/20 hover:bg-[#c9a46a] hover:text-white transition-all duration-300"
                    >
                        <span class="text-lg leading-none">+</span>
                        Nueva colección
                    </a>
                </div>
            </div>

            {{-- Success message --}}
            @if(session('success'))
                <div class="mb-8 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 flex items-start gap-3 shadow-sm">
                    <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center font-bold">
                        ✓
                    </div>
                    <div>
                        <p class="font-semibold">Operación realizada correctamente</p>
                        <p class="text-sm text-emerald-700">
                            {{ session('success') }}
                        </p>
                    </div>
                </div>
            @endif

            {{-- Stats --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
                <div class="rounded-3xl bg-white border border-slate-200 p-5 shadow-sm">
                    <p class="text-sm text-slate-500 font-medium">Total de colecciones</p>
                    <p class="mt-2 text-3xl font-black text-slate-900">
                        {{ $collections->total() }}
                    </p>
                </div>

                <div class="rounded-3xl bg-white border border-slate-200 p-5 shadow-sm">
                    <p class="text-sm text-slate-500 font-medium">Página actual</p>
                    <p class="mt-2 text-3xl font-black text-slate-900">
                        {{ $collections->count() }}
                    </p>
                </div>

                <div class="rounded-3xl bg-white border border-slate-200 p-5 shadow-sm">
                    <p class="text-sm text-slate-500 font-medium">Gestión</p>
                    <p class="mt-2 text-3xl font-black text-[#9a7440]">
                        ADS
                    </p>
                </div>
            </div>

            {{-- Desktop table --}}
            <div class="hidden md:block bg-white rounded-[2rem] border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">
                            Listado de colecciones
                        </h2>
                        <p class="text-sm text-slate-500">
                            Revisa el estado, archivos y enlace público de cada pantalla.
                        </p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-slate-50 text-slate-500 uppercase text-xs tracking-wider">
                                <th class="text-left px-6 py-4 font-bold">Colección</th>
                                <th class="text-left px-6 py-4 font-bold">Modo</th>
                                <th class="text-left px-6 py-4 font-bold">Archivos</th>
                                <th class="text-left px-6 py-4 font-bold">Estado</th>
                                <th class="text-right px-6 py-4 font-bold">Acciones</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse($collections as $collection)
                                <tr class="group hover:bg-slate-50/80 transition">
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#1f2024] to-[#9a7440] text-white flex items-center justify-center font-black shadow-sm">
                                                {{ strtoupper(substr($collection->title, 0, 1)) }}
                                            </div>

                                            <div>
                                                <div class="font-bold text-slate-900 group-hover:text-[#9a7440] transition">
                                                    {{ $collection->title }}
                                                </div>

                                                <div class="mt-1 inline-flex items-center gap-1 text-xs text-slate-500 bg-slate-100 px-2.5 py-1 rounded-full">
                                                    <span>/pantallas/{{ $collection->slug }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-5">
                                        <span class="inline-flex items-center px-3 py-1.5 rounded-full bg-[#9a7440]/10 text-[#9a7440] font-bold capitalize">
                                            {{ $collection->display_mode }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-5">
                                        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-slate-100 text-slate-700 font-semibold">
                                            <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                                            {{ $collection->media_count }} archivos
                                        </div>
                                    </td>

                                    <td class="px-6 py-5">
                                        @if($collection->is_active)
                                            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-700 font-bold border border-emerald-100">
                                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                                Activa
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-red-50 text-red-700 font-bold border border-red-100">
                                                <span class="w-2 h-2 rounded-full bg-red-500"></span>
                                                Inactiva
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-5">
                                        <div class="flex items-center justify-end gap-3">
                                            <a
                                                href="{{ route('screens.ads.show', $collection->slug) }}"
                                                target="_blank"
                                                class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-slate-100 text-slate-800 font-bold hover:bg-[#1f2024] hover:text-white transition"
                                            >
                                                Ver pantalla
                                            </a>

                                            <a
                                                href="{{ route('admin.ads.media.create', $collection) }}"
                                                class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-[#9a7440] text-white font-bold hover:bg-[#1f2024] transition"
                                            >
                                                Archivos
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-16 text-center">
                                        <div class="mx-auto w-16 h-16 rounded-3xl bg-slate-100 flex items-center justify-center text-3xl mb-4">
                                            📺
                                        </div>

                                        <h3 class="text-lg font-bold text-slate-900">
                                            No hay colecciones todavía
                                        </h3>

                                        <p class="mt-2 text-slate-500">
                                            Crea tu primera colección para comenzar a mostrar publicidad en pantallas.
                                        </p>

                                        <a
                                            href="{{ route('admin.ads.create') }}"
                                            class="mt-5 inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-[#1f2024] text-white font-bold hover:bg-[#9a7440] transition"
                                        >
                                            Crear colección
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Mobile cards --}}
            <div class="md:hidden space-y-4">
                @forelse($collections as $collection)
                    <div class="bg-white border border-slate-200 rounded-3xl p-5 shadow-sm">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#1f2024] to-[#9a7440] text-white flex items-center justify-center font-black">
                                    {{ strtoupper(substr($collection->title, 0, 1)) }}
                                </div>

                                <div>
                                    <h3 class="font-bold text-slate-900">
                                        {{ $collection->title }}
                                    </h3>

                                    <p class="mt-1 text-xs text-slate-500">
                                        /pantallas/{{ $collection->slug }}
                                    </p>
                                </div>
                            </div>

                            @if($collection->is_active)
                                <span class="shrink-0 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold">
                                    Activa
                                </span>
                            @else
                                <span class="shrink-0 px-3 py-1 rounded-full bg-red-50 text-red-700 text-xs font-bold">
                                    Inactiva
                                </span>
                            @endif
                        </div>

                        <div class="grid grid-cols-2 gap-3 mt-5">
                            <div class="rounded-2xl bg-slate-50 p-4">
                                <p class="text-xs text-slate-500 font-medium">Modo</p>
                                <p class="mt-1 font-bold text-slate-900 capitalize">
                                    {{ $collection->display_mode }}
                                </p>
                            </div>

                            <div class="rounded-2xl bg-slate-50 p-4">
                                <p class="text-xs text-slate-500 font-medium">Archivos</p>
                                <p class="mt-1 font-bold text-slate-900">
                                    {{ $collection->media_count }}
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-5">
                            <a
                                href="{{ route('screens.ads.show', $collection->slug) }}"
                                target="_blank"
                                class="inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-slate-100 text-slate-900 font-bold hover:bg-[#1f2024] hover:text-white transition"
                            >
                                Ver pantalla
                            </a>

                            <a
                                href="{{ route('admin.ads.media.create', $collection) }}"
                                class="inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-[#9a7440] text-white font-bold hover:bg-[#1f2024] transition"
                            >
                                Gestionar archivos
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="bg-white border border-slate-200 rounded-3xl p-8 text-center shadow-sm">
                        <div class="mx-auto w-16 h-16 rounded-3xl bg-slate-100 flex items-center justify-center text-3xl mb-4">
                            📺
                        </div>

                        <h3 class="text-lg font-bold text-slate-900">
                            No hay colecciones todavía
                        </h3>

                        <p class="mt-2 text-sm text-slate-500">
                            Crea tu primera colección para comenzar a mostrar publicidad.
                        </p>

                        <a
                            href="{{ route('admin.ads.create') }}"
                            class="mt-5 inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-[#1f2024] text-white font-bold hover:bg-[#9a7440] transition"
                        >
                            Crear colección
                        </a>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            @if($collections->hasPages())
                <div class="mt-8 bg-white border border-slate-200 rounded-3xl px-5 py-4 shadow-sm">
                    {{ $collections->links() }}
                </div>
            @endif

        </div>
    </div>
</x-layouts.authenticated>