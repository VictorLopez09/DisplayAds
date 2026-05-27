<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $collection->title }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            background: #030303;
            font-family: Arial, Helvetica, sans-serif;
        }

        .screen {
            position: relative;
            width: 100vw;
            height: 100vh;
            overflow: hidden;
            background: #030303;
        }

        .stage {
            position: absolute;
            inset: 0;
            overflow: hidden;
            background: #030303;
        }

        .media-layer {
            position: absolute;
            inset: 0;
            opacity: 0;
            transform: scale(1.035);
            transition:
                opacity 1400ms cubic-bezier(.22, 1, .36, 1),
                transform 4200ms cubic-bezier(.22, 1, .36, 1);
            pointer-events: none;
            will-change: opacity, transform;
            background: #030303;
        }

        .media-layer.is-active {
            opacity: 1;
            transform: scale(1);
            pointer-events: auto;
            z-index: 2;
        }

        .media-layer.is-leaving {
            opacity: 0;
            transform: scale(1.015);
            z-index: 1;
        }

        .media-layer img,
        .media-layer video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            background: #030303;
        }

        .media-layer a {
            display: block;
            width: 100%;
            height: 100%;
        }

        .empty {
            position: absolute;
            inset: 0;
            z-index: 10;
            display: grid;
            place-items: center;
            text-align: center;
            padding: 2rem;
            color: #ffffff;
            background:
                radial-gradient(circle at top, rgba(154, 116, 64, 0.25), transparent 40%),
                #030303;
        }

        .empty-box {
            max-width: 720px;
            padding: 3rem;
            border-radius: 2rem;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(18px);
        }

        .empty h1 {
            margin: 0 0 1rem;
            font-size: clamp(2rem, 5vw, 4.5rem);
            line-height: 1;
        }

        .empty p {
            margin: 0;
            color: #bfb8a0;
            font-size: clamp(1rem, 2vw, 1.35rem);
        }
    </style>
</head>
<body>
    <main class="screen">
        <div id="stage" class="stage"></div>

        @if($mediaItems->isEmpty())
            <section class="empty">
                <div class="empty-box">
                    <h1>No hay publicidad disponible</h1>
                    <p>
                        No existe contenido activo para esta colección en este horario.
                    </p>
                </div>
            </section>
        @endif
    </main>

    <script>
        const collection = @json([
            'title' => $collection->title,
            'defaultDuration' => $collection->default_duration_seconds,
        ]);

        const mediaItems = @json($mediaItems);

        const stage = document.getElementById('stage');

        let currentIndex = 0;
        let activeLayer = null;
        let timer = null;

        const transitionMs = 1400;

        function clearCurrentTimer() {
            if (timer) {
                clearTimeout(timer);
                timer = null;
            }
        }

        function getDuration(item) {
            const duration = Number(item.duration_seconds || collection.defaultDuration || 8);
            return Math.max(duration, 2);
        }

        function goToNextItem() {
            if (!mediaItems.length) {
                return;
            }

            currentIndex = (currentIndex + 1) % mediaItems.length;
            showItem(currentIndex);
        }

        function wrapWithLink(item, element) {
            if (!item.link_url) {
                return element;
            }

            const link = document.createElement('a');
            link.href = item.link_url;
            link.target = '_blank';
            link.rel = 'noopener noreferrer';
            link.appendChild(element);

            return link;
        }

        function createLayer(content) {
            const layer = document.createElement('div');
            layer.className = 'media-layer';
            layer.appendChild(content);

            return layer;
        }

        function activateLayer(newLayer) {
            const oldLayer = activeLayer;

            stage.appendChild(newLayer);

            requestAnimationFrame(() => {
                newLayer.classList.add('is-active');
            });

            if (oldLayer) {
                oldLayer.classList.remove('is-active');
                oldLayer.classList.add('is-leaving');

                setTimeout(() => {
                    oldLayer.remove();
                }, transitionMs + 200);
            }

            activeLayer = newLayer;
        }

        function scheduleNext(seconds) {
            clearCurrentTimer();
            timer = setTimeout(goToNextItem, seconds * 1000);
        }

        function showImage(item) {
            const image = new Image();

            image.alt = item.title || collection.title;
            image.decoding = 'async';

            image.onload = () => {
                const layer = createLayer(wrapWithLink(item, image));
                activateLayer(layer);
                scheduleNext(getDuration(item));
            };

            image.onerror = goToNextItem;
            image.src = item.src;
        }

        function showVideo(item) {
            const video = document.createElement('video');

            video.src = item.src;
            video.autoplay = true;
            video.muted = true;
            video.playsInline = true;
            video.controls = false;
            video.preload = 'auto';

            let videoReady = false;

            video.addEventListener('loadeddata', () => {
                if (videoReady) {
                    return;
                }

                videoReady = true;

                const layer = createLayer(wrapWithLink(item, video));
                activateLayer(layer);

                video.play().catch(() => {
                    scheduleNext(getDuration(item));
                });
            });

            video.addEventListener('loadedmetadata', () => {
                const customDuration = Number(item.duration_seconds || 0);
                const realVideoDuration = Math.ceil(video.duration || 0);
                const finalDuration = customDuration || realVideoDuration || getDuration(item);

                scheduleNext(Math.max(finalDuration, 2));
            });

            video.addEventListener('ended', goToNextItem);
            video.addEventListener('error', goToNextItem);
        }

        function showItem(index) {
            clearCurrentTimer();

            const item = mediaItems[index];

            if (!item || !item.src) {
                goToNextItem();
                return;
            }

            if (item.type === 'video') {
                showVideo(item);
                return;
            }

            showImage(item);
        }

        if (mediaItems.length > 0) {
            showItem(currentIndex);
        }

        document.addEventListener('visibilitychange', () => {
            if (!document.hidden && mediaItems.length > 0) {
                showItem(currentIndex);
            }
        });
    </script>
</body>
</html>