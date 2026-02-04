<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Store Micro Ads Player</title>
    <style>
        body {
            margin: 0;
            background: #000;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        #player {
            width: 100vw;
            height: 100vh;
            object-fit: cover;
        }

        #fallback {
            color: #fff;
            font-family: Arial, sans-serif;
            text-align: center;
        }
    </style>
</head>
<body>
    <div id="fallback">Loading ads...</div>
    <img id="player" alt="Ad" style="display:none;" />
    <video id="video" muted autoplay playsinline style="display:none;"></video>

    <script>
        const screenId = {{ $screen->id }};
        const token = new URLSearchParams(window.location.search).get('token');
        const playlistUrl = `/api/player/playlist?screen_id=${screenId}&token=${token}`;
        const heartbeatUrl = '/api/player/heartbeat';
        const impressionUrl = '/api/player/impression';

        const fallback = document.getElementById('fallback');
        const imageEl = document.getElementById('player');
        const videoEl = document.getElementById('video');

        let playlist = [];
        let index = 0;
        let timer = null;

        async function fetchPlaylist() {
            const response = await fetch(playlistUrl);
            if (!response.ok) {
                return;
            }
            const data = await response.json();
            playlist = data.playlist || [];
            index = 0;
            playNext();
        }

        function showFallback() {
            fallback.style.display = 'block';
            imageEl.style.display = 'none';
            videoEl.style.display = 'none';
        }

        function playNext() {
            clearTimeout(timer);

            if (!playlist.length) {
                showFallback();
                return;
            }

            const asset = playlist[index % playlist.length];
            index += 1;

            sendImpression(asset.id);

            if (asset.type === 'video') {
                imageEl.style.display = 'none';
                videoEl.style.display = 'block';
                videoEl.src = asset.asset_url;
                videoEl.onended = () => playNext();
                videoEl.play();
            } else {
                videoEl.pause();
                videoEl.style.display = 'none';
                imageEl.style.display = 'block';
                imageEl.src = asset.asset_url;
                timer = setTimeout(playNext, asset.duration_seconds * 1000);
            }
        }

        async function sendHeartbeat() {
            await fetch(heartbeatUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ screen_id: screenId, token, meta: { userAgent: navigator.userAgent } })
            });
        }

        async function sendImpression(assetId) {
            await fetch(impressionUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ screen_id: screenId, token, asset_id: assetId })
            });
        }

        fetchPlaylist();
        setInterval(fetchPlaylist, 120000);
        setInterval(sendHeartbeat, 30000);
    </script>
</body>
</html>
