<x-layouts.authenticated>
    <div class="max-w-5xl mx-auto px-6 py-10">
        <div class="mb-8">
            <p class="text-sm uppercase tracking-[0.25em] text-[#9a7440] font-semibold">
                Archivos de publicidad
            </p>

            <h1 class="text-3xl font-bold text-gray-900">
                {{ $collection->title }}
            </h1>

            <p class="mt-2 text-gray-600">
                URL pública de reproducción:
                <a
                    href="{{ route('screens.ads.show', $collection->slug) }}"
                    target="_blank"
                    class="text-[#9a7440] font-semibold underline">
                    {{ route('screens.ads.show', $collection->slug) }}
                </a>
            </p>
        </div>

        @if(session('success'))
        <div class="mb-6 rounded-2xl bg-green-50 border border-green-200 text-green-700 p-4">
            {{ session('success') }}
        </div>
        @endif

        <form
            method="POST"
            action="{{ route('admin.ads.media.store', $collection) }}"
            enctype="multipart/form-data"
            class="bg-white rounded-3xl shadow-sm border border-gray-200 p-6 space-y-6">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Imágenes o videos
                </label>

                <input
                    type="file"
                    name="files[]"
                    multiple
                    accept="image/*,video/*"
                    class="w-full rounded-2xl border border-gray-300 p-4"
                    required>

                <p class="mt-2 text-sm text-gray-500">
                    Puedes subir JPG, PNG, WEBP, GIF, MP4, WEBM o MOV.
                </p>

                @error('files')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror

                @error('files.*')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Link opcional
                    </label>
                    <input
                        type="url"
                        name="link_url"
                        value="{{ old('link_url') }}"
                        placeholder="https://..."
                        class="w-full rounded-2xl border border-gray-300 p-4 focus:border-[#9a7440] focus:ring-[#9a7440]">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Duración opcional por imagen
                    </label>
                    <input
                        type="number"
                        name="duration_seconds"
                        value="{{ old('duration_seconds') }}"
                        min="2"
                        max="300"
                        placeholder="Ej. 10"
                        class="w-full rounded-2xl border border-gray-300 p-4 focus:border-[#9a7440] focus:ring-[#9a7440]">
                </div>

                <div class="rounded-[2rem] bg-white border border-slate-200 shadow-sm p-6 sm:p-8">
                    <div class="mb-6">
                        <p class="text-xs uppercase tracking-[0.25em] text-[#9a7440] font-black">
                            Programación del archivo
                        </p>
                        <h2 class="mt-2 text-2xl font-black text-slate-900">
                            Horario de visualización
                        </h2>
                        <p class="mt-2 text-sm text-slate-500">
                            Define cuándo se mostrará esta imagen o video en la pantalla.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block mb-2 text-sm font-bold text-slate-800">
                                Fecha y hora de inicio
                            </label>

                            <input
                                type="datetime-local"
                                name="starts_at"
                                value="{{ old('starts_at') }}"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-5 py-4 text-sm font-semibold outline-none focus:border-[#9a7440] focus:bg-white focus:ring-4 focus:ring-[#9a7440]/10">
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-bold text-slate-800">
                                Fecha y hora de finalización
                            </label>

                            <input
                                type="datetime-local"
                                name="ends_at"
                                value="{{ old('ends_at') }}"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-5 py-4 text-sm font-semibold outline-none focus:border-[#9a7440] focus:bg-white focus:ring-4 focus:ring-[#9a7440]/10">
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-bold text-slate-800">
                                Hora diaria de inicio
                            </label>

                            <input
                                type="time"
                                name="daily_start_time"
                                value="{{ old('daily_start_time') }}"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-5 py-4 text-sm font-semibold outline-none focus:border-[#9a7440] focus:bg-white focus:ring-4 focus:ring-[#9a7440]/10">
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-bold text-slate-800">
                                Hora diaria de finalización
                            </label>

                            <input
                                type="time"
                                name="daily_end_time"
                                value="{{ old('daily_end_time') }}"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-5 py-4 text-sm font-semibold outline-none focus:border-[#9a7440] focus:bg-white focus:ring-4 focus:ring-[#9a7440]/10">
                        </div>
                    </div>

                    <div class="mt-6">
                        <label class="block mb-3 text-sm font-bold text-slate-800">
                            Días en los que se mostrará
                        </label>

                        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-3">
                            @php
                            $days = [
                            1 => 'Lunes',
                            2 => 'Martes',
                            3 => 'Miércoles',
                            4 => 'Jueves',
                            5 => 'Viernes',
                            6 => 'Sábado',
                            7 => 'Domingo',
                            ];

                            $selectedDays = old('weekdays', []);
                            @endphp

                            @foreach($days as $value => $label)
                            <label class="cursor-pointer">
                                <input
                                    type="checkbox"
                                    name="weekdays[]"
                                    value="{{ $value }}"
                                    @checked(in_array($value, $selectedDays))
                                    class="peer sr-only">

                                <span class="flex items-center justify-center rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-bold text-slate-600 transition peer-checked:border-[#9a7440] peer-checked:bg-[#9a7440] peer-checked:text-white hover:border-[#9a7440]/50">
                                    {{ $label }}
                                </span>
                            </label>
                            @endforeach
                        </div>

                        <p class="mt-3 text-xs text-slate-500">
                            Si no seleccionas días, el archivo podrá mostrarse cualquier día.
                        </p>
                    </div>

                    <div class="mt-6">
                        <label class="flex items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-slate-50 p-4 cursor-pointer">
                            <div>
                                <p class="text-sm font-black text-slate-900">
                                    Archivo activo
                                </p>
                                <p class="text-xs text-slate-500">
                                    Si está desactivado, no se mostrará aunque tenga horario.
                                </p>
                            </div>

                            <input
                                type="checkbox"
                                name="is_active"
                                value="1"
                                @checked(old('is_active', 1))
                                class="h-5 w-5 rounded border-slate-300 text-[#9a7440] focus:ring-[#9a7440]">
                        </label>
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <button
                    type="submit"
                    class="px-6 py-3 rounded-2xl bg-[#1f2024] text-white font-semibold hover:bg-[#9a7440] transition">
                    Subir archivos
                </button>
            </div>
        </form>

        <div class="mt-10 grid md:grid-cols-3 gap-5 d-flex justify-center items-center">
            @foreach($collection->media as $item)
            <div class="rounded-3xl overflow-hidden border border-gray-200 bg-white shadow-sm">
                <div class="aspect-video bg-gray-100">
                    @if($item->src)
                    @if($item->type === 'video')
                    <video
                        src="{{ $item->src }}"
                        class="w-full h-full object-cover"
                        controls>
                    </video>
                    @else
                    <img
                        src="{{ $item->src }}"
                        alt="{{ $item->title ?? 'Publicidad' }}"
                        class="w-full h-full object-cover">
                    @endif
                    @else
                    <div class="flex items-center justify-center h-full text-sm text-gray-400">
                        Sin archivo
                    </div>
                    @endif

                </div>

                <div class="flex items-center gap-2">
                    <a
                        href="{{ route('admin.ads.media.edit', $item) }}"
                        class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-[#1f2024] text-white text-sm font-semibold hover:bg-[#9a7440] transition">
                        Editar
                    </a>

                    <form
                        action="{{ route('admin.ads.media.destroy', $item) }}"
                        method="POST"
                        onsubmit="return confirm('¿Seguro que deseas eliminar este archivo?')">
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-red-600 text-white text-sm font-semibold hover:bg-red-700 transition">
                            Eliminar
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</x-layouts.authenticated>