<x-layouts.authenticated>
    <div class="min-h-screen bg-[#f6f3ee]">
        <div class="relative overflow-hidden">
            {{-- Background decoration --}}
            <div class="pointer-events-none absolute inset-0">
                <div class="absolute -top-32 -right-32 h-96 w-96 rounded-full bg-[#9a7440]/20 blur-3xl"></div>
                <div class="absolute top-80 -left-32 h-96 w-96 rounded-full bg-[#1f2024]/10 blur-3xl"></div>
            </div>

            <div class="relative mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">

                {{-- Top bar --}}
                <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <a
                            href="{{ route('admin.ads.index') }}"
                            class="inline-flex items-center gap-2 text-sm font-bold text-gray-500 transition hover:text-[#9a7440]"
                        >
                            <span>←</span>
                            Volver a colecciones
                        </a>
                    </div>

                    <div class="inline-flex items-center gap-2 rounded-full border border-[#9a7440]/20 bg-white/80 px-4 py-2 text-xs font-bold uppercase tracking-[0.25em] text-[#9a7440] shadow-sm backdrop-blur">
                        <span class="h-2 w-2 rounded-full bg-[#9a7440]"></span>
                        Nueva publicidad
                    </div>
                </div>

                {{-- Hero --}}
                <div class="mb-8 overflow-hidden rounded-[2.5rem] bg-[#1f2024] shadow-2xl shadow-[#1f2024]/20">
                    <div class="relative">
                        <div class="absolute inset-0 bg-gradient-to-br from-[#9a7440]/40 via-transparent to-black/50"></div>
                        <div class="absolute -right-24 -top-24 h-80 w-80 rounded-full bg-[#9a7440]/30 blur-3xl"></div>
                        <div class="absolute -bottom-24 left-20 h-80 w-80 rounded-full bg-white/10 blur-3xl"></div>

                        <div class="relative grid gap-8 px-6 py-10 sm:px-10 lg:grid-cols-[1fr_360px] lg:items-end lg:px-12 lg:py-12">
                            <div>
                                <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/10 px-4 py-2 text-xs font-black uppercase tracking-[0.28em] text-[#e3d3b7] backdrop-blur">
                                    <span class="h-2 w-2 rounded-full bg-[#c9a46a]"></span>
                                    Publicidad
                                </div>

                                <h1 class="max-w-3xl text-3xl font-black tracking-tight text-white sm:text-4xl lg:text-5xl">
                                    Crear colección de publicidad
                                </h1>

                                <p class="mt-4 max-w-2xl text-sm leading-7 text-white/70 sm:text-base">
                                    Configura una colección para mostrar imágenes o videos en tus pantallas públicas,
                                    con programación por fecha, modo de reproducción y duración personalizada.
                                </p>
                            </div>

                            <div class="rounded-[2rem] border border-white/10 bg-white/10 p-5 text-white backdrop-blur">
                                <p class="text-xs font-bold uppercase tracking-[0.22em] text-[#e3d3b7]">
                                    Vista rápida
                                </p>

                                <div class="mt-4 grid grid-cols-2 gap-3">
                                    <div class="rounded-2xl bg-white/10 p-4">
                                        <p class="text-xs text-white/50">Tipo</p>
                                        <p class="mt-1 font-black">Ads</p>
                                    </div>

                                    <div class="rounded-2xl bg-white/10 p-4">
                                        <p class="text-xs text-white/50">Formato</p>
                                        <p class="mt-1 font-black">Pantalla</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.ads.store') }}" class="grid gap-8 lg:grid-cols-[1fr_380px]">
                    @csrf

                    {{-- Main form --}}
                    <div class="space-y-6">

                        {{-- General information --}}
                        <section class="overflow-hidden rounded-[2rem] border border-white bg-white shadow-sm">
                            <div class="border-b border-gray-100 bg-gradient-to-r from-white to-[#fbf7f1] px-6 py-5 sm:px-8">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#9a7440]/10 text-lg font-black text-[#9a7440]">
                                        01
                                    </div>

                                    <div>
                                        <p class="text-xs font-black uppercase tracking-[0.24em] text-[#9a7440]">
                                            Información general
                                        </p>
                                        <h2 class="mt-1 text-xl font-black text-gray-900">
                                            Datos de la colección
                                        </h2>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-6 p-6 sm:p-8">
                                <div>
                                    <label class="mb-2 block text-sm font-black text-gray-800">
                                        Título de la colección
                                    </label>

                                    <input
                                        type="text"
                                        name="title"
                                        value="{{ old('title') }}"
                                        placeholder="Ej. Publicidad Foro 2026"
                                        required
                                        class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-5 py-4 text-sm font-semibold text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-[#9a7440] focus:bg-white focus:ring-4 focus:ring-[#9a7440]/10 @error('title') border-red-400 focus:border-red-500 focus:ring-red-100 @enderror"
                                    >

                                    @error('title')
                                        <p class="mt-2 text-sm font-semibold text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="mb-2 block text-sm font-black text-gray-800">
                                        Descripción
                                    </label>

                                    <textarea
                                        name="description"
                                        rows="5"
                                        placeholder="Agrega una descripción interna para identificar esta campaña"
                                        class="w-full resize-none rounded-2xl border border-gray-200 bg-gray-50 px-5 py-4 text-sm font-semibold text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-[#9a7440] focus:bg-white focus:ring-4 focus:ring-[#9a7440]/10 @error('description') border-red-400 focus:border-red-500 focus:ring-red-100 @enderror"
                                    >{{ old('description') }}</textarea>

                                    @error('description')
                                        <p class="mt-2 text-sm font-semibold text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>
                            </div>
                        </section>

                        {{-- Playback settings --}}
                        <section class="overflow-hidden rounded-[2rem] border border-white bg-white shadow-sm">
                            <div class="border-b border-gray-100 bg-gradient-to-r from-white to-[#fbf7f1] px-6 py-5 sm:px-8">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#9a7440]/10 text-lg font-black text-[#9a7440]">
                                        02
                                    </div>

                                    <div>
                                        <p class="text-xs font-black uppercase tracking-[0.24em] text-[#9a7440]">
                                            Reproducción
                                        </p>
                                        <h2 class="mt-1 text-xl font-black text-gray-900">
                                            Configuración visual
                                        </h2>
                                    </div>
                                </div>
                            </div>

                            <div class="p-6 sm:p-8">
                                <div class="grid gap-5 md:grid-cols-2">
                                    <div>
                                        <label class="mb-2 block text-sm font-black text-gray-800">
                                            Modo de reproducción
                                        </label>

                                        <select
                                            name="display_mode"
                                            class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-5 py-4 text-sm font-black text-gray-900 outline-none transition focus:border-[#9a7440] focus:bg-white focus:ring-4 focus:ring-[#9a7440]/10 @error('display_mode') border-red-400 focus:border-red-500 focus:ring-red-100 @enderror"
                                        >
                                            <option value="carousel" @selected(old('display_mode', 'carousel') === 'carousel')>
                                                Carrusel mixto
                                            </option>
                                            <option value="video" @selected(old('display_mode') === 'video')>
                                                Videos
                                            </option>
                                        </select>

                                        @error('display_mode')
                                            <p class="mt-2 text-sm font-semibold text-red-600">
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="mb-2 block text-sm font-black text-gray-800">
                                            Duración por imagen
                                        </label>

                                        <div class="relative">
                                            <input
                                                type="number"
                                                name="default_duration_seconds"
                                                value="{{ old('default_duration_seconds', 8) }}"
                                                min="2"
                                                max="120"
                                                class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-5 py-4 pr-28 text-sm font-black text-gray-900 outline-none transition focus:border-[#9a7440] focus:bg-white focus:ring-4 focus:ring-[#9a7440]/10 @error('default_duration_seconds') border-red-400 focus:border-red-500 focus:ring-red-100 @enderror"
                                            >

                                            <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 rounded-xl bg-white px-3 py-1.5 text-xs font-black text-gray-500 shadow-sm">
                                                segundos
                                            </span>
                                        </div>

                                        @error('default_duration_seconds')
                                            <p class="mt-2 text-sm font-semibold text-red-600">
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mt-6 rounded-2xl border border-[#9a7440]/15 bg-[#9a7440]/5 p-4">
                                    <p class="text-sm font-bold text-gray-800">
                                        Recomendación:
                                    </p>
                                    <p class="mt-1 text-sm leading-6 text-gray-600">
                                        Para imágenes en pantalla, una duración entre 6 y 10 segundos suele funcionar bien.
                                        Para videos, el sistema puede respetar la duración del archivo.
                                    </p>
                                </div>
                            </div>
                        </section>

                        {{-- Schedule --}}
                        <section class="overflow-hidden rounded-[2rem] border border-white bg-white shadow-sm">
                            <div class="border-b border-gray-100 bg-gradient-to-r from-white to-[#fbf7f1] px-6 py-5 sm:px-8">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#9a7440]/10 text-lg font-black text-[#9a7440]">
                                        03
                                    </div>

                                    <div>
                                        <p class="text-xs font-black uppercase tracking-[0.24em] text-[#9a7440]">
                                            Programación
                                        </p>
                                        <h2 class="mt-1 text-xl font-black text-gray-900">
                                            Fechas de publicación
                                        </h2>
                                    </div>
                                </div>
                            </div>

                            <div class="p-6 sm:p-8">
                                <div class="grid gap-5 md:grid-cols-2">
                                    <div>
                                        <label class="mb-2 block text-sm font-black text-gray-800">
                                            Fecha de inicio
                                        </label>

                                        <input
                                            type="datetime-local"
                                            name="starts_at"
                                            value="{{ old('starts_at') }}"
                                            class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-5 py-4 text-sm font-black text-gray-900 outline-none transition focus:border-[#9a7440] focus:bg-white focus:ring-4 focus:ring-[#9a7440]/10 @error('starts_at') border-red-400 focus:border-red-500 focus:ring-red-100 @enderror"
                                        >

                                        @error('starts_at')
                                            <p class="mt-2 text-sm font-semibold text-red-600">
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="mb-2 block text-sm font-black text-gray-800">
                                            Fecha de finalización
                                        </label>

                                        <input
                                            type="datetime-local"
                                            name="ends_at"
                                            value="{{ old('ends_at') }}"
                                            class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-5 py-4 text-sm font-black text-gray-900 outline-none transition focus:border-[#9a7440] focus:bg-white focus:ring-4 focus:ring-[#9a7440]/10 @error('ends_at') border-red-400 focus:border-red-500 focus:ring-red-100 @enderror"
                                        >

                                        @error('ends_at')
                                            <p class="mt-2 text-sm font-semibold text-red-600">
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                                    <div class="rounded-2xl bg-gray-50 p-4">
                                        <p class="text-xs font-black uppercase tracking-[0.18em] text-gray-400">
                                            Inicio
                                        </p>
                                        <p class="mt-2 text-sm font-semibold text-gray-600">
                                            Puedes dejarlo vacío para activar inmediatamente.
                                        </p>
                                    </div>

                                    <div class="rounded-2xl bg-gray-50 p-4">
                                        <p class="text-xs font-black uppercase tracking-[0.18em] text-gray-400">
                                            Finalización
                                        </p>
                                        <p class="mt-2 text-sm font-semibold text-gray-600">
                                            Puedes dejarlo vacío si no tendrá fecha límite.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>

                    {{-- Sidebar --}}
                    <aside class="space-y-6 lg:sticky lg:top-24 lg:self-start">

                        {{-- Status --}}
                        <div class="rounded-[2rem] border border-white bg-white p-6 shadow-sm">
                            <div class="mb-5">
                                <p class="text-xs font-black uppercase tracking-[0.24em] text-[#9a7440]">
                                    Estado
                                </p>
                                <h3 class="mt-2 text-lg font-black text-gray-900">
                                    Publicación
                                </h3>
                            </div>

                            <label class="group flex cursor-pointer items-center justify-between gap-4 rounded-2xl border border-gray-200 bg-gray-50 p-4 transition hover:border-[#9a7440]/40 hover:bg-[#faf7f1]">
                                <div>
                                    <p class="text-sm font-black text-gray-900">
                                        Activar colección
                                    </p>
                                    <p class="mt-1 text-xs leading-5 text-gray-500">
                                        La colección estará disponible para mostrarse en pantalla.
                                    </p>
                                </div>

                                <input
                                    type="checkbox"
                                    name="is_active"
                                    value="1"
                                    @checked(old('is_active', 1))
                                    class="peer sr-only"
                                >

                                <span class="relative h-7 w-12 rounded-full bg-gray-300 transition peer-checked:bg-[#9a7440]">
                                    <span class="absolute left-1 top-1 h-5 w-5 rounded-full bg-white shadow transition peer-checked:translate-x-5"></span>
                                </span>
                            </label>

                            @error('is_active')
                                <p class="mt-2 text-sm font-semibold text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Summary --}}
                        <div class="overflow-hidden rounded-[2rem] bg-[#1f2024] text-white shadow-2xl shadow-[#1f2024]/20">
                            <div class="relative p-6">
                                <div class="absolute -right-16 -top-16 h-48 w-48 rounded-full bg-[#9a7440]/30 blur-3xl"></div>

                                <div class="relative">
                                    <p class="text-xs font-black uppercase tracking-[0.24em] text-[#d7c7aa]">
                                        Resumen
                                    </p>

                                    <h3 class="mt-3 text-2xl font-black">
                                        Lista para crear
                                    </h3>

                                    <p class="mt-3 text-sm leading-6 text-white/65">
                                        Después de crear la colección podrás subir imágenes o videos para mostrarlos
                                        en tus pantallas públicas.
                                    </p>

                                    <div class="mt-6 space-y-3 text-sm">
                                        <div class="flex items-center justify-between rounded-2xl border border-white/10 bg-white/10 px-4 py-3">
                                            <span class="text-white/55">Tipo</span>
                                            <span class="font-black text-white">Publicidad</span>
                                        </div>

                                        <div class="flex items-center justify-between rounded-2xl border border-white/10 bg-white/10 px-4 py-3">
                                            <span class="text-white/55">Estado inicial</span>
                                            <span class="font-black text-white">Activa</span>
                                        </div>

                                        <div class="flex items-center justify-between rounded-2xl border border-white/10 bg-white/10 px-4 py-3">
                                            <span class="text-white/55">Archivos</span>
                                            <span class="font-black text-white">Después</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="rounded-[2rem] border border-white bg-white p-4 shadow-sm">
                            <div class="flex flex-col-reverse gap-3">
                                <a
                                    href="{{ route('admin.ads.index') }}"
                                    class="inline-flex w-full items-center justify-center rounded-2xl border border-gray-200 bg-white px-6 py-4 text-sm font-black text-gray-700 transition hover:bg-gray-50 hover:text-[#1f2024]"
                                >
                                    Cancelar
                                </a>

                                <button
                                    type="submit"
                                    class="inline-flex w-full items-center justify-center gap-2 rounded-2xl bg-[#1f2024] px-6 py-4 text-sm font-black text-white shadow-lg shadow-[#1f2024]/20 transition hover:-translate-y-0.5 hover:bg-[#9a7440] hover:shadow-xl"
                                >
                                    <span>Crear colección</span>
                                    <span>→</span>
                                </button>
                            </div>
                        </div>
                    </aside>
                </form>
            </div>
        </div>
    </div>
</x-layouts.authenticated>