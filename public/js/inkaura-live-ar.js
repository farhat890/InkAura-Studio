(function () {
    'use strict';

    const startButton = document.getElementById('startLiveAR');
    const removeButton = document.getElementById('removeLiveAR');
    const stopButton = document.getElementById('stopLiveAR');

    const viewport = document.getElementById('liveARViewport');
    const activeArtImg = document.getElementById('activeArtworkPreview');
    const statusElement = document.getElementById('liveARStatus');

    let video = null;
    let artworkFrame = null;
    let artworkOverlay = null;
    let stream = null;

    let cameraRunning = false;
    let scanTimer = null;
    let geminiTimer = null;
    let artworkVisible = true;
    let smoothedQuad = null;
    let geminiActiveQuad = null;
    let geminiBusy = false;

    const canvas = document.createElement('canvas');
    const ctx = canvas.getContext('2d', { willReadFrequently: true });
    const clamp = (v, min, max) => Math.max(min, Math.min(max, v));

    function setStatus(msg) {
        if (statusElement) statusElement.textContent = msg;
    }

    function setButtons(active) {
        if (startButton) startButton.disabled = active;
        if (stopButton) stopButton.disabled = !active;
        if (removeButton) removeButton.disabled = !active;
    }

    function getArtworkSource() {
        if (!activeArtImg) return '';
        const src = activeArtImg.currentSrc || activeArtImg.src || '';
        return src && src !== window.location.href ? src : '';
    }

    function ensureOverlay() {
        if (!viewport) return;
        const placeholder = viewport.querySelector('.ia-live-placeholder');
        if (placeholder) placeholder.style.display = 'none';

        if (!video) {
            video = document.createElement('video');
            video.id = 'inkauraLiveCamera';
            video.autoplay = true;
            video.muted = true;
            video.playsInline = true;
            video.setAttribute('playsinline', '');
            video.setAttribute('webkit-playsinline', '');
            Object.assign(video.style, {
                position: 'absolute', inset: '0', width: '100%', height: '100%',
                objectFit: 'cover', zIndex: '1', background: '#111'
            });
            viewport.appendChild(video);
        }

        if (!artworkFrame) {
            artworkFrame = document.createElement('div');
            artworkFrame.id = 'inkauraArtworkOverlayFrame';
            Object.assign(artworkFrame.style, {
                position: 'absolute', left: '0', top: '0',
                transformOrigin: '0 0', zIndex: '3', pointerEvents: 'none',
                display: 'none', padding: '10px',
                background: 'linear-gradient(135deg, #f3dc99, #9d7524 45%, #e7c873 75%, #7b5714)',
                boxShadow: '0 20px 40px rgba(0,0,0,0.42), inset 0 0 0 1px rgba(255,255,255,0.45)',
                borderRadius: '2px', boxSizing: 'border-box'
            });

            const mat = document.createElement('div');
            Object.assign(mat.style, {
                width: '100%', height: '100%', padding: '8px',
                background: '#faf7f0', boxShadow: 'inset 0 1px 4px rgba(0,0,0,0.35)',
                boxSizing: 'border-box'
            });

            artworkOverlay = document.createElement('img');
            artworkOverlay.id = 'inkauraArtworkOverlay';
            artworkOverlay.alt = 'Calligraphy AR Preview';
            Object.assign(artworkOverlay.style, {
                display: 'block', width: '100%', height: '100%', objectFit: 'cover'
            });

            mat.appendChild(artworkOverlay);
            artworkFrame.appendChild(mat);
            viewport.appendChild(artworkFrame);
        }

        const src = getArtworkSource();
        if (src && artworkOverlay.src !== src) {
            artworkOverlay.src = src;
        }
    }

    // Automatic AI Wall Plane, Distance & Perspective Estimator
    function detectWallAutomatically() {
        if (!video || !video.videoWidth || !viewport) return null;

        const w = 160;
        const h = 120;
        canvas.width = w;
        canvas.height = h;
        ctx.drawImage(video, 0, 0, w, h);

        const data = ctx.getImageData(0, 0, w, h).data;
        const lum = new Float32Array(w * h);
        let avgLum = 0;

        for (let i = 0; i < w * h; i++) {
            const p = i * 4;
            const yVal = 0.299 * data[p] + 0.587 * data[p + 1] + 0.114 * data[p + 2];
            lum[i] = yVal;
            avgLum += yVal;
        }
        avgLum /= (w * h);

        let leftEnergy = 0;
        let rightEnergy = 0;
        let centerClutter = 0;
        const rowEnergy = new Float32Array(h);

        // Divide upper wall into 3 horizontal zones to pick cleanest open wall center
        const zoneClutter = [0, 0, 0];

        for (let y = 4; y < h - 4; y++) {
            let rowSum = 0;
            for (let x = 4; x < w - 4; x++) {
                const idx = y * w + x;
                const gx = Math.abs(lum[idx + 1] - lum[idx - 1]);
                const gy = Math.abs(lum[idx + w] - lum[idx - w]);
                const g = gx + gy;
                rowSum += g;

                if (y > h * 0.12 && y < h * 0.68) {
                    if (x < w * 0.42) leftEnergy += gy;
                    else if (x > w * 0.58) rightEnergy += gy;

                    if (x > w * 0.3 && x < w * 0.7) centerClutter += g;

                    const z = x < w * 0.36 ? 0 : (x < w * 0.64 ? 1 : 2);
                    zoneClutter[z] += g;
                }
            }
            rowEnergy[y] = rowSum / (w - 8);
        }

        // Detect ceiling line and furniture/sofa/floor horizon automatically
        let wallTop = 0.10;
        let wallBottom = 0.72;
        let bestTop = 0;
        for (let y = Math.floor(h * 0.05); y < Math.floor(h * 0.34); y++) {
            if (rowEnergy[y] > bestTop && rowEnergy[y] > 16) {
                bestTop = rowEnergy[y];
                wallTop = y / h + 0.03;
            }
        }
        let bestBottom = 0;
        for (let y = Math.floor(h * 0.45); y < Math.floor(h * 0.86); y++) {
            if (rowEnergy[y] > bestBottom && rowEnergy[y] > 18) {
                bestBottom = rowEnergy[y];
                wallBottom = y / h - 0.03;
            }
        }

        wallTop = clamp(wallTop, 0.08, 0.30);
        wallBottom = clamp(wallBottom, wallTop + 0.30, 0.80);

        const wallSpan = clamp(wallBottom - wallTop, 0.30, 0.68);
        const avgCenterEdge = centerClutter / (w * h * 0.22);

        // Automatic Zoom/Scale Decision based on camera distance & wall openness:
        // Low clutter & wide smooth surface => camera is close to wall => larger artwork (zoom in)
        // High room boundaries & tighter upper band => camera is far across room => smaller scale (zoom out)
        let autoScale = 0.32;
        let distanceLabel = 'Normal Wall Distance';
        if (avgCenterEdge < 6.5 && wallSpan > 0.50) {
            autoScale = 0.42; // Close-up clear wall -> auto zoom in
            distanceLabel = 'Close Wall (Auto Zoomed In)';
        } else if (wallSpan < 0.40 || avgCenterEdge > 15) {
            autoScale = 0.24; // Far room view -> auto zoom out
            distanceLabel = 'Wide Room (Auto Zoomed Out)';
        }

        // Pick smoothest horizontal wall center slightly favoring center (0.50)
        let centerX = 0.50;
        const minZone = Math.min(zoneClutter[0], zoneClutter[1], zoneClutter[2]);
        if (zoneClutter[1] > minZone * 1.45) {
            centerX = zoneClutter[0] < zoneClutter[2] ? 0.38 : 0.62;
        }

        const tilt = clamp((rightEnergy - leftEnergy) / Math.max(1, rightEnergy + leftEnergy) * 0.11, -0.07, 0.07);
        const centerY = (wallTop + wallBottom) * 0.46;

        const brightness = clamp(0.78 + (avgLum / 255) * 0.34, 0.76, 1.08);
        if (artworkFrame) {
            artworkFrame.style.filter = `brightness(${brightness.toFixed(2)})`;
        }

        return { centerX, centerY, wallSpan, autoScale, tilt, distanceLabel };
    }

    function buildArtQuad(plane) {
        const rect = viewport.getBoundingClientRect();
        const vw = rect.width;
        const vh = rect.height;

        const naturalRatio = (artworkOverlay && artworkOverlay.naturalHeight)
            ? artworkOverlay.naturalWidth / artworkOverlay.naturalHeight
            : 0.8;

        const baseSize = Math.min(vw, vh) * plane.autoScale;
        const artW = naturalRatio >= 1 ? baseSize : baseSize * naturalRatio;
        const artH = naturalRatio >= 1 ? baseSize / naturalRatio : baseSize;

        const cx = vw * plane.centerX;
        const cy = vh * plane.centerY;
        const halfW = artW / 2;
        const halfH = artH / 2;

        const leftScale = 1 + plane.tilt;
        const rightScale = 1 - plane.tilt;

        return [
            { x: cx - halfW, y: cy - halfH * leftScale },
            { x: cx + halfW, y: cy - halfH * rightScale },
            { x: cx + halfW, y: cy + halfH * rightScale },
            { x: cx - halfW, y: cy + halfH * leftScale }
        ];
    }

    function solveHomography(w, h, dst) {
        const src = [{ x: 0, y: 0 }, { x: w, y: 0 }, { x: w, y: h }, { x: 0, y: h }];
        const A = [];
        const B = [];
        for (let i = 0; i < 4; i++) {
            const { x, y } = src[i];
            const { x: u, y: v } = dst[i];
            A.push([x, y, 1, 0, 0, 0, -u * x, -u * y]); B.push(u);
            A.push([0, 0, 0, x, y, 1, -v * x, -v * y]); B.push(v);
        }
        const n = 8;
        for (let col = 0; col < n; col++) {
            let piv = col;
            for (let r = col + 1; r < n; r++) if (Math.abs(A[r][col]) > Math.abs(A[piv][col])) piv = r;
            if (Math.abs(A[piv][col]) < 1e-7) return null;
            [A[col], A[piv]] = [A[piv], A[col]];
            [B[col], B[piv]] = [B[piv], B[col]];
            const div = A[col][col];
            for (let j = col; j < n; j++) A[col][j] /= div;
            B[col] /= div;
            for (let r = 0; r < n; r++) {
                if (r === col) continue;
                const f = A[r][col];
                for (let j = col; j < n; j++) A[r][j] -= f * A[col][j];
                B[r] -= f * B[col];
            }
        }
        return B;
    }

    function renderQuad(quad) {
        if (!artworkFrame || !artworkVisible || !quad) return;
        if (!smoothedQuad) {
            smoothedQuad = quad;
        } else {
            smoothedQuad = quad.map((pt, idx) => ({
                x: smoothedQuad[idx].x * 0.74 + pt.x * 0.26,
                y: smoothedQuad[idx].y * 0.74 + pt.y * 0.26
            }));
        }

        const frameW = 300;
        const ratio = (artworkOverlay && artworkOverlay.naturalHeight)
            ? artworkOverlay.naturalWidth / artworkOverlay.naturalHeight
            : 0.8;
        const frameH = Math.round(frameW / ratio);

        const h = solveHomography(frameW, frameH, smoothedQuad);
        if (!h) return;
        const [a, b, c, d, e, f, g, i] = h;

        artworkFrame.style.width = `${frameW}px`;
        artworkFrame.style.height = `${frameH}px`;
        artworkFrame.style.transform = `matrix3d(${a},${d},0,${g},${b},${e},0,${i},0,0,1,0,${c},${f},0,1)`;
        artworkFrame.style.display = 'block';
    }

    function runFrameScan() {
        if (!cameraRunning || !artworkVisible) return;
        if (geminiActiveQuad) {
            renderQuad(geminiActiveQuad);
            return;
        }
        const plane = detectWallAutomatically();
        if (plane) {
            renderQuad(buildArtQuad(plane));
            setStatus(`AI Auto-Fitted: ${plane.distanceLabel}`);
        }
    }

    async function autoGeminiWallRefine() {
        if (!cameraRunning || !video || !viewport || geminiBusy) return;
        const endpoint = viewport.dataset.analyzeUrl;
        const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
        if (!endpoint || !video.videoWidth) return;

        geminiBusy = true;
        try {
            const snap = document.createElement('canvas');
            snap.width = 640;
            snap.height = Math.round(640 * (video.videoHeight / Math.max(1, video.videoWidth)));
            snap.getContext('2d').drawImage(video, 0, 0, snap.width, snap.height);

            const res = await fetch(endpoint, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify({ image: snap.toDataURL('image/jpeg', 0.8) })
            });
            const json = await res.json();
            if (json.success && json.data && Array.isArray(json.data.art_box) && json.data.art_box.length === 4) {
                const rect = viewport.getBoundingClientRect();
                geminiActiveQuad = json.data.art_box.map(pt => ({ x: pt.x * rect.width, y: pt.y * rect.height }));
                renderQuad(geminiActiveQuad);
                setStatus(`AI Auto-Fitted (${json.data.distance || 'auto'} wall distance & perspective)`);
            } else {
                geminiActiveQuad = null;
            }
        } catch (_) {
            geminiActiveQuad = null;
        } finally {
            geminiBusy = false;
        }
    }

    async function startAR() {
        if (cameraRunning) return;
        const src = getArtworkSource();
        if (!src) {
            setStatus('Please select a calligraphy artwork above first.');
            return;
        }

        try {
            setStatus('Opening camera & auto-scanning wall...');
            const constraintsList = [
                { audio: false, video: { facingMode: { ideal: 'environment' }, width: { ideal: 1280 }, height: { ideal: 720 } } },
                { audio: false, video: true }
            ];
            for (const c of constraintsList) {
                try {
                    stream = await navigator.mediaDevices.getUserMedia(c);
                    break;
                } catch (_) { /* try fallback */ }
            }
            if (!stream) throw new Error('Could not access camera. Please allow camera permission.');

            ensureOverlay();
            video.srcObject = stream;
            await video.play();

            cameraRunning = true;
            artworkVisible = true;
            geminiActiveQuad = null;
            smoothedQuad = null;
            setButtons(true);

            setTimeout(runFrameScan, 220);
            scanTimer = setInterval(runFrameScan, 180);

            // Auto-call Gemini Vision periodically in background to lock exact wall perspective automatically
            setTimeout(autoGeminiWallRefine, 1100);
            geminiTimer = setInterval(autoGeminiWallRefine, 7000);
        } catch (err) {
            stopCamera();
            setStatus(err.message || 'Camera could not start.');
        }
    }

    function stopCamera() {
        if (scanTimer) { clearInterval(scanTimer); scanTimer = null; }
        if (geminiTimer) { clearInterval(geminiTimer); geminiTimer = null; }
        if (stream) { stream.getTracks().forEach(t => t.stop()); stream = null; }
        if (video) { video.pause(); video.srcObject = null; video.remove(); video = null; }
        if (artworkFrame) artworkFrame.style.display = 'none';
        const placeholder = viewport?.querySelector('.ia-live-placeholder');
        if (placeholder) placeholder.style.display = 'grid';
        cameraRunning = false;
        geminiActiveQuad = null;
        smoothedQuad = null;
        setButtons(false);
        setStatus('Live AR camera stopped.');
    }

    if (startButton) startButton.addEventListener('click', startAR);
    if (removeButton) removeButton.addEventListener('click', () => {
        artworkVisible = !artworkVisible;
        if (!artworkVisible && artworkFrame) {
            artworkFrame.style.display = 'none';
            removeButton.textContent = 'Show Art';
            setStatus('Artwork hidden.');
        } else {
            removeButton.textContent = 'Hide Art';
            runFrameScan();
        }
    });
    if (stopButton) stopButton.addEventListener('click', stopCamera);

    window.InkAuraSetLiveArtwork = function (url) {
        if (activeArtImg && url) activeArtImg.src = url;
        if (artworkOverlay && url) {
            artworkOverlay.src = url;
            if (cameraRunning && artworkVisible) runFrameScan();
        }
    };

    window.addEventListener('beforeunload', stopCamera);
    setButtons(false);
})();
