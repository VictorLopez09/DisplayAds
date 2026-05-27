<x-layouts.authenticated>
    <div class="max-w-5xl mx-auto px-6 py-10">
        <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <p class="text-sm uppercase tracking-[0.25em] text-[#9a7440] font-semibold">
                    Publicidad
                </p>

                <h1 class="text-3xl font-bold text-gray-900">
                    Editar archivo
                </h1>

                <p class="mt-2 text-gray-500">
                    Colección: {{ $media->collection->title }}
                </p>
            </div>

            <a
                href="{{ route('admin.ads.media.create', $media->collection) }}"
                class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-gray-100 text-gray-800 font-semibold hover:bg-gray-200 transition"
            >
                Volver
            </a>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-2xl bg-red-50 border border-red-200 p-5 text-red-700">
                <p class="font-bold mb-2">Revisa los siguientes errores:</p>

                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @php
            $selectedWeekdays = collect(old('weekdays', $media->weekdays ?? []))
                ->map(fn ($day) => (int) $day)
                ->all();

            $weekdays = [
                1 => 'Lunes',
                2 => 'Martes',
                3 => 'Miércoles',
                4 => 'Jueves',
                5 => 'Viernes',
                6 => 'Sábado',
                7 => 'Domingo',
            ];
        @endphp

        <form
            action="{{ route('admin.ads.media.update', $media) }}"
            method="POST"
            enctype="multipart/form-data"
            class="bg-white rounded-[2rem] shadow-xl shadow-black/5 border border-gray-100 overflow-hidden"
        >
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-0">
                <div class="p-6 md:p-8 bg-[#1f2024] text-white">
                    <p class="text-sm uppercase tracking-[0.25em] text-[#bfb8a0] font-semibold mb-4">
                        Vista actual
                    </p>

                    <div class="aspect-video rounded-3xl overflow-hidden bg-black border border-white/10">
                        @if($media->type === 'video')
                            <video
                                src="{{ $media->src }}"
                                class="w-full h-full object-cover"
                                controls
                            ></video>
                        @else
                            <img
                                src="{{ $media->src }}"
                                alt="{{ $media->title ?? 'Publicidad' }}"
                                class="w-full h-full object-cover"
                            >
                        @endif
                    </div>

                    <div class="mt-6 space-y-2 text-sm text-white/70">
                        <p>
                            <span class="text-white font-semibold">Tipo:</span>
                            {{ $media->type === 'video' ? 'Video' : 'Imagen' }}
                        </p>

                        <p>
                            <span class="text-white font-semibold">Duración:</span>
                            {{ $media->duration_seconds ?? $media->collection->default_duration_seconds }} segundos
                        </p>

                        <p>
                            <span class="text-white font-semibold">Estado:</span>
                            {{ $media->is_active ? 'Activo' : 'Inactivo' }}
                        </p>
                    </div>
                </div>

                <div class="p-6 md:p-8 space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Cambiar archivo
                        </label>

                        <input
                            type="file"
                            name="file"
                            accept="image/jpeg,image/png,image/webp,image/gif,video/mp4,video/webm,video/quicktime"
                            class="block w-full rounded-2xl border-gray-200 bg-gray-50 px-4 py-3 text-gray-700 focus:border-[#9a7440] focus:ring-[#9a7440]"
                        >

                        <p class="mt-2 text-xs text-gray-500">
                            Si subes un nuevo archivo, reemplazará el archivo actual.
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Tipo
                        </label>

                        <select
                            name="type"
                            class="w-full rounded-2xl border-gray-200 bg-gray-50 px-4 py-3 focus:border-[#9a7440] focus:ring-[#9a7440]"
                        >
                            <option value="image" @selected(old('type', $media->type) === 'image')>
                                Imagen
                            </option>
                            <option value="video" @selected(old('type', $media->type) === 'video')>
                                Video
                            </option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            URL externa de imagen/video
                        </label>

                        <input
                            type="url"
                            name="url"
                            value="{{ old('url', $media->url) }}"
                            placeholder="https://..."
                            class="w-full rounded-2xl border-gray-200 bg-gray-50 px-4 py-3 focus:border-[#9a7440] focus:ring-[#9a7440]"
                        >

                        <p class="mt-2 text-xs text-gray-500">
                            Si colocas una URL externa, se usará antes que el archivo local.
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Título
                        </label>

                        <input
                            type="text"
                            name="title"
                            value="{{ old('title', $media->title) }}"
                            class="w-full rounded-2xl border-gray-200 bg-gray-50 px-4 py-3 focus:border-[#9a7440] focus:ring-[#9a7440]"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Descripción
                        </label>

                        <textarea
                            name="caption"
                            rows="3"
                            class="w-full rounded-2xl border-gray-200 bg-gray-50 px-4 py-3 focus:border-[#9a7440] focus:ring-[#9a7440]"
                        >{{ old('caption', $media->caption) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Link al hacer clic
                        </label>

                        <input
                            type="url"
                            name="link_url"
                            value="{{ old('link_url', $media->link_url) }}"
                            placeholder="https://..."
                            class="w-full rounded-2xl border-gray-200 bg-gray-50 px-4 py-3 focus:border-[#9a7440] focus:ring-[#9a7440]"
                        >
                    </div>
                </div>
            </div>

            <div class="p-6 md:p-8 border-t border-gray-100 bg-gray-50">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Duración en segundos
                        </label>

                        <input
                            type="number"
                            name="duration_seconds"
                            min="2"
                            max="300"
                            value="{{ old('duration_seconds', $media->duration_seconds) }}"
                            class="w-full rounded-2xl border-gray-200 bg-white px-4 py-3 focus:border-[#9a7440] focus:ring-[#9a7440]"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Orden
                        </label>

                        <input
                            type="number"
                            name="sort_order"
                            min="0"
                            value="{{ old('sort_order', $media->sort_order) }}"
                            class="w-full rounded-2xl border-gray-200 bg-white px-4 py-3 focus:border-[#9a7440] focus:ring-[#9a7440]"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Inicia
                        </label>

                        <input
                            type="datetime-local"
                            name="starts_at"
                            value="{{ old('starts_at', optional($media->starts_at)->format('Y-m-d\TH:i')) }}"
                            class="w-full rounded-2xl border-gray-200 bg-white px-4 py-3 focus:border-[#9a7440] focus:ring-[#9a7440]"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Termina
                        </label>

                        <input
                            type="datetime-local"
                            name="ends_at"
                            value="{{ old('ends_at', optional($media->ends_at)->format('Y-m-d\TH:i')) }}"
                            class="w-full rounded-2xl border-gray-200 bg-white px-4 py-3 focus:border-[#9a7440] focus:ring-[#9a7440]"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Hora diaria de inicio
                        </label>

                        <input
                            type="time"
                            name="daily_start_time"
                            value="{{ old('daily_start_time', $media->daily_start_time ? \Carbon\Carbon::parse($media->daily_start_time)->format('H:i') : null) }}"
                            class="w-full rounded-2xl border-gray-200 bg-white px-4 py-3 focus:border-[#9a7440] focus:ring-[#9a7440]"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Hora diaria de fin
                        </label>

                        <input
                            type="time"
                            name="daily_end_time"
                            value="{{ old('daily_end_time', $media->daily_end_time ? \Carbon\Carbon::parse($media->daily_end_time)->format('H:i') : null) }}"
                            class="w-full rounded-2xl border-gray-200 bg-white px-4 py-3 focus:border-[#9a7440] focus:ring-[#9a7440]"
                        >
                    </div>
                </div>

                <div class="mt-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                        Días de la semana
                    </label>

                    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-3">
                        @foreach($weekdays as $value => $label)
                            <label class="flex items-center gap-2 rounded-2xl bg-white border border-gray-200 px-4 py-3 cursor-pointer hover:border-[#9a7440] transition">
                                <input
                                    type="checkbox"
                                    name="weekdays[]"
                                    value="{{ $value }}"
                                    @checked(in_array($value, $selectedWeekdays))
                                    class="rounded border-gray-300 text-[#9a7440] focus:ring-[#9a7440]"
                                >

                                <span class="text-sm font-medium text-gray-700">
                                    {{ $label }}
                                </span>
                            </label>
                        @endforeach
                    </div>

                    <p class="mt-2 text-xs text-gray-500">
                        Si no seleccionas ningún día, la publicidad podrá mostrarse cualquier día.
                    </p>
                </div>

                <div class="mt-6">
                    <label class="inline-flex items-center gap-3 rounded-2xl bg-white border border-gray-200 px-5 py-4 cursor-pointer">
                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            @checked(old('is_active', $media->is_active))
                            class="rounded border-gray-300 text-[#9a7440] focus:ring-[#9a7440]"
                        >

                        <span>
                            <span class="block font-semibold text-gray-800">
                                Publicidad activa
                            </span>
                            <span class="block text-sm text-gray-500">
                                Si está desactivada, no aparecerá en la pantalla pública.
                            </span>
                        </span>
                    </label>
                </div>

                <div class="mt-8 flex flex-col sm:flex-row gap-3 sm:justify-end">
                    <a
                        href="{{ route('admin.ads.media.create', $media->collection) }}"
                        class="inline-flex items-center justify-center px-6 py-3 rounded-2xl bg-white border border-gray-200 text-gray-700 font-semibold hover:bg-gray-100 transition"
                    >
                        Cancelar
                    </a>

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center px-6 py-3 rounded-2xl bg-[#1f2024] text-white font-semibold hover:bg-[#9a7440] transition"
                    >
                        Guardar cambios
                    </button>
                </div>
            </div>
        </form>
    </div>
</x-layouts.authenticated>