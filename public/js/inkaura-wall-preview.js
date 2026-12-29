/*
 * InkAura Studio — Auto wall fit module
 * Optional OpenCV.js is loaded on demand. If unavailable, a visible heuristic fallback is used.
 * No external API key is required.
 */
(function () {
    'use strict';

    const DEFAULT_OPENCV_SRC = 'https://docs.opencv.org/4.x/opencv.js';
    const clamp = (v, min, max) => Math.max(min, Math.min(max, v));
    const sleep = (ms) => new Promise(resolve => setTimeout(resolve, ms));

    function safeImageUrl(value) {
        if (!value || typeof value !== 'string') return '';
        const trimmed = value.trim();
        if (/^(blob:|data:image\/(png|jpe?g|webp|gif|avif);base64,)/i.test(trimmed)) return trimmed;
        try {
            const parsed = new URL(trimmed, window.location.href);
            if (parsed.protocol === 'http:' || parsed.protocol === 'https:') return parsed.href;
        } catch (_) { /* invalid URL */ }
        return '';
    }

    function imageFromFile(file) {
        return new Promise((resolve, reject) => {
            if (!file || !file.type || !file.type.startsWith('image/')) {
                reject(new Error('Please choose a valid image file.'));
                return;
            }
            const url = URL.createObjectURL(file);
            const img = new Image();
            img.onload = () => resolve({ img, url, revoke: () => URL.revokeObjectURL(url) });
            img.onerror = () => {
                URL.revokeObjectURL(url);
                reject(new Error('The selected image could not be opened.'));
            };
            img.src = url;
        });
    }

    function orderQuad(points) {
        // Returns [top-left, top-right, bottom-right, bottom-left].
        const pts = points.map(p => ({ x: Number(p.x), y: Number(p.y) }));
        const sums = pts.map(p => p.x + p.y);
        const diffs = pts.map(p => p.x - p.y);
        const tl = pts[sums.indexOf(Math.min.apply(null, sums))];
        const br = pts[sums.indexOf(Math.max.apply(null, sums))];
        const tr = pts[diffs.indexOf(Math.max.apply(null, diffs))];
        const bl = pts[diffs.indexOf(Math.min.apply(null, diffs))];
        return [tl, tr, br, bl];
    }

    function quadArea(q) {
        let sum = 0;
        for (let i = 0; i < q.length; i++) {
            const a = q[i], b = q[(i + 1) % q.length];
            sum += a.x * b.y - b.x * a.y;
        }
        return Math.abs(sum / 2);
    }

    function loadOpenCv(src, timeoutMs) {
        if (window.cv && window.cv.Mat && window.cv.findContours) return Promise.resolve(window.cv);
        if (window.__inkAuraOpenCvPromise) return window.__inkAuraOpenCvPromise;
        window.__inkAuraOpenCvPromise = new Promise((resolve, reject) => {
            const script = document.createElement('script');
            script.async = true;
            script.src = src || DEFAULT_OPENCV_SRC;
            script.dataset.inkauraOpenCv = '1';
            let settled = false;
            const finish = (err, value) => {
                if (settled) return;
                settled = true;
                clearInterval(poll);
                clearTimeout(timeout);
                if (err) reject(err); else resolve(value);
            };
            const poll = setInterval(() => {
                if (window.cv && window.cv.Mat && window.cv.findContours) finish(null, window.cv);
            }, 100);
            const timeout = setTimeout(() => finish(new Error('OpenCV.js did not finish loading in time.')), timeoutMs || 10000);
            script.onerror = () => finish(new Error('OpenCV.js could not be loaded.'));
            script.onload = () => {
                if (window.cv && window.cv.Mat && window.cv.findContours) finish(null, window.cv);
                // OpenCV.js initializes asynchronously after the script onload event.
            };
            document.head.appendChild(script);
        }).catch(error => {
            // Allow another attempt later (e.g. after the network becomes available).
            window.__inkAuraOpenCvPromise = null;
            throw error;
        });
        return window.__inkAuraOpenCvPromise;
    }

    function imageToSmallCanvas(image, maxWidth) {
        const scale = Math.min(1, (maxWidth || 800) / image.naturalWidth);
        const canvas = document.createElement('canvas');
        canvas.width = Math.max(1, Math.round(image.naturalWidth * scale));
        canvas.height = Math.max(1, Math.round(image.naturalHeight * scale));
        const ctx = canvas.getContext('2d', { willReadFrequently: true });
        ctx.drawImage(image, 0, 0, canvas.width, canvas.height);
        return canvas;
    }

    function cvDetectWall(image, cv) {
        const canvas = imageToSmallCanvas(image, 900);
        const w = canvas.width, h = canvas.height;
        let src, gray, blurred, edges, contours, hierarchy, approx, lines;
        try {
            src = cv.imread(canvas);
            gray = new cv.Mat();
            blurred = new cv.Mat();
            edges = new cv.Mat();
            contours = new cv.MatVector();
            hierarchy = new cv.Mat();
            approx = new cv.Mat();
            lines = new cv.Mat();
            cv.cvtColor(src, gray, cv.COLOR_RGBA2GRAY, 0);
            cv.GaussianBlur(gray, blurred, new cv.Size(5, 5), 0, 0, cv.BORDER_DEFAULT);
            cv.Canny(blurred, edges, 45, 135);

            // First pass: look for a large, credible four-corner region mostly in the upper room.
            cv.findContours(edges, contours, hierarchy, cv.RETR_LIST, cv.CHAIN_APPROX_SIMPLE);
            const contourCandidates = [];
            for (let i = 0; i < contours.size(); i++) {
                const contour = contours.get(i);
                const perimeter = cv.arcLength(contour, true);
                if (perimeter < Math.min(w, h) * 0.35) { contour.delete(); continue; }
                cv.approxPolyDP(contour, approx, 0.018 * perimeter, true);
                if (approx.rows === 4 && cv.isContourConvex(approx)) {
                    const raw = [];
                    for (let p = 0; p < 4; p++) raw.push({ x: approx.data32S[p * 2], y: approx.data32S[p * 2 + 1] });
                    const q = orderQuad(raw);
                    const minX = Math.min.apply(null, q.map(p => p.x));
                    const maxX = Math.max.apply(null, q.map(p => p.x));
                    const minY = Math.min.apply(null, q.map(p => p.y));
                    const maxY = Math.max.apply(null, q.map(p => p.y));
                    const areaRatio = quadArea(q) / (w * h);
                    const widthRatio = (maxX - minX) / w;
                    const heightRatio = (maxY - minY) / h;
                    const bottomRatio = maxY / h;
                    // Reject the complete image border and tiny rectangles/artworks/furniture.
                    const isFullImageBorder = minX < w * 0.025 && maxX > w * 0.975 && minY < h * 0.025 && maxY > h * 0.94;
                    if (!isFullImageBorder && areaRatio >= 0.16 && widthRatio >= 0.45 && heightRatio >= 0.24 && minY < h * 0.43 && bottomRatio >= 0.32 && bottomRatio <= 0.84) {
                        const aspect = widthRatio / Math.max(0.01, heightRatio);
                        const score = areaRatio * 2.2 + widthRatio * 0.7 + (bottomRatio < 0.77 ? 0.15 : 0) - Math.abs(aspect - 1.55) * 0.025;
                        contourCandidates.push({ q, score });
                    }
                }
                contour.delete();
            }
            if (contourCandidates.length) {
                contourCandidates.sort((a, b) => b.score - a.score);
                const best = contourCandidates[0];
                return { quad: best.q.map(p => ({ x: p.x / w, y: p.y / h })), confidence: clamp(0.58 + best.score * 0.16, 0.58, 0.86), method: 'OpenCV wall-region quadrilateral' };
            }

            // Second pass: line evidence. Long horizontal boundaries (wall/ceiling and sofa top) plus vertical room edges.
            cv.HoughLinesP(edges, lines, 1, Math.PI / 180, Math.max(32, Math.round(w * 0.055)), Math.max(55, w * 0.14), 22);
            const horizontal = [], vertical = [];
            for (let i = 0; i < lines.rows; i++) {
                const x1 = lines.data32S[i * 4], y1 = lines.data32S[i * 4 + 1];
                const x2 = lines.data32S[i * 4 + 2], y2 = lines.data32S[i * 4 + 3];
                const dx = x2 - x1, dy = y2 - y1;
                const len = Math.hypot(dx, dy);
                if (len < w * 0.12) continue;
                if (Math.abs(dy) < Math.max(6, len * 0.13)) {
                    const y = ((y1 + y2) / 2) / h;
                    if (y >= 0.035 && y <= 0.80) horizontal.push({ y, len, x1: Math.min(x1, x2) / w, x2: Math.max(x1, x2) / w });
                } else if (Math.abs(dx) < Math.max(10, len * 0.22) && len > h * 0.18) {
                    const xm = ((x1 + x2) / 2) / w;
                    const topY = Math.min(y1, y2) / h, bottomY = Math.max(y1, y2) / h;
                    if (xm > 0.025 && xm < 0.975) vertical.push({ x: xm, len, topY, bottomY });
                }
            }
            horizontal.sort((a, b) => b.len - a.len);
            const topLine = horizontal.filter(l => l.y >= 0.035 && l.y <= 0.38).sort((a, b) => (b.len * (1 - b.y * 0.35)) - (a.len * (1 - a.y * 0.35)))[0];
            const topY = topLine ? clamp(topLine.y, 0.035, 0.42) : 0.065;
            const bottomLine = horizontal.filter(l => l.y >= Math.max(0.34, topY + 0.20) && l.y <= 0.81)
                .sort((a, b) => (b.len * (1 - Math.abs(b.y - 0.58) * 0.7)) - (a.len * (1 - Math.abs(a.y - 0.58) * 0.7)))[0];
            const bottomY = bottomLine ? clamp(bottomLine.y - 0.018, topY + 0.25, 0.82) : 0.62;
            const leftLine = vertical.filter(l => l.x < 0.47 && l.bottomY > topY + 0.15 && l.topY < bottomY)
                .sort((a, b) => b.len - a.len)[0];
            const rightLine = vertical.filter(l => l.x > 0.53 && l.bottomY > topY + 0.15 && l.topY < bottomY)
                .sort((a, b) => b.len - a.len)[0];
            const leftTop = leftLine ? clamp(leftLine.x + (leftLine.topY - topY) * 0.06, 0.02, 0.42) : 0.055;
            const leftBottom = leftLine ? clamp(leftLine.x + (leftLine.bottomY - bottomY) * 0.06, 0.02, 0.44) : leftTop;
            const rightTop = rightLine ? clamp(rightLine.x - (rightLine.topY - topY) * 0.06, 0.56, 0.98) : 0.945;
            const rightBottom = rightLine ? clamp(rightLine.x - (rightLine.bottomY - bottomY) * 0.06, 0.56, 0.98) : rightTop;
            const quad = [
                { x: leftTop, y: topY }, { x: rightTop, y: topY },
                { x: rightBottom, y: bottomY }, { x: leftBottom, y: bottomY }
            ];
            return { quad, confidence: (topLine && bottomLine ? 0.62 : 0.48) + (leftLine && rightLine ? 0.12 : 0), method: 'OpenCV edge and line detection' };
        } finally {
            [src, gray, blurred, edges, contours, hierarchy, approx, lines].forEach(mat => { if (mat && mat.delete) mat.delete(); });
        }
    }

    function heuristicDetectWall(image) {
        const canvas = imageToSmallCanvas(image, 500);
        const { width: w, height: h } = canvas;
        const ctx = canvas.getContext('2d', { willReadFrequently: true });
        const pixels = ctx.getImageData(0, 0, w, h).data;
        const rowEnergy = new Array(h).fill(0);
        const colEnergy = new Array(w).fill(0);
        const grayAt = (x, y) => {
            const i = (y * w + x) * 4;
            return (pixels[i] * 0.299 + pixels[i + 1] * 0.587 + pixels[i + 2] * 0.114);
        };
        // Sample gradients sparsely for a fast no-dependency fallback.
        for (let y = 1; y < h; y += 1) {
            let sum = 0, count = 0;
            for (let x = 0; x < w; x += 3) { sum += Math.abs(grayAt(x, y) - grayAt(x, y - 1)); count++; }
            rowEnergy[y] = sum / Math.max(1, count);
        }
        for (let x = 1; x < w; x += 1) {
            let sum = 0, count = 0;
            for (let y = Math.floor(h * 0.08); y < h * 0.78; y += 3) { sum += Math.abs(grayAt(x, y) - grayAt(x - 1, y)); count++; }
            colEnergy[x] = sum / Math.max(1, count);
        }
        let top = 0.065, bottom = 0.62;
        let topScore = 0, bottomScore = 0;
        for (let y = Math.floor(h * 0.04); y < Math.floor(h * 0.36); y++) {
            const score = rowEnergy[y] * (1 - (y / h) * 0.25);
            if (score > topScore) { topScore = score; top = y / h; }
        }
        // The strongest long boundary above the lower room is often the top edge of a sofa/headboard.
        for (let y = Math.floor(h * 0.36); y < Math.floor(h * 0.80); y++) {
            const score = rowEnergy[y] * (1 - Math.abs(y / h - 0.59) * 0.65);
            if (score > bottomScore) { bottomScore = score; bottom = y / h - 0.02; }
        }
        top = clamp(top, 0.035, 0.35);
        bottom = clamp(bottom, top + 0.26, 0.82);
        let left = 0.055, right = 0.945, leftScore = 0, rightScore = 0;
        for (let x = Math.floor(w * 0.025); x < Math.floor(w * 0.44); x++) {
            const score = colEnergy[x];
            if (score > leftScore) { leftScore = score; left = x / w; }
        }
        for (let x = Math.floor(w * 0.56); x < Math.floor(w * 0.975); x++) {
            const score = colEnergy[x];
            if (score > rightScore) { rightScore = score; right = x / w; }
        }
        // Ignore busy edges that would make an implausibly narrow wall.
        if (right - left < 0.48) { left = 0.055; right = 0.945; }
        return {
            quad: [
                { x: clamp(left, 0.02, 0.40), y: top },
                { x: clamp(right, 0.60, 0.98), y: top },
                { x: clamp(right - 0.005, 0.60, 0.98), y: bottom },
                { x: clamp(left + 0.005, 0.02, 0.40), y: bottom }
            ],
            confidence: 0.34,
            method: 'fast image-edge estimate (check the corners)'
        };
    }

    function interpolateQuad(q, u, v) {
        const topX = q[0].x + (q[1].x - q[0].x) * u;
        const topY = q[0].y + (q[1].y - q[0].y) * u;
        const botX = q[3].x + (q[2].x - q[3].x) * u;
        const botY = q[3].y + (q[2].y - q[3].y) * u;
        return { x: topX + (botX - topX) * v, y: topY + (botY - topY) * v };
    }

    function roomPixelPoints(normalizedQuad, width, height) {
        return normalizedQuad.map(p => ({ x: p.x * width, y: p.y * height }));
    }

    function solveHomography(width, height, quad) {
        // Map local rectangle [0,w] x [0,h] to [TL, TR, BR, BL] via a projective homography.
        const p0 = quad[0], p1 = quad[1], p2 = quad[2], p3 = quad[3];
        const dx1 = p1.x - p2.x, dx2 = p3.x - p2.x, dx3 = p0.x - p1.x + p2.x - p3.x;
        const dy1 = p1.y - p2.y, dy2 = p3.y - p2.y, dy3 = p0.y - p1.y + p2.y - p3.y;
        let gNorm = 0, hNorm = 0;
        const denominator = dx1 * dy2 - dx2 * dy1;
        if (Math.abs(dx3) > 1e-7 || Math.abs(dy3) > 1e-7) {
            if (Math.abs(denominator) < 1e-8) throw new Error('The detected wall corners are too close to a degenerate perspective shape.');
            // These two values are solved for normalized source coordinates (0..1).
            gNorm = (dx3 * dy2 - dx2 * dy3) / denominator;
            hNorm = (dx1 * dy3 - dx3 * dy1) / denominator;
        }
        return {
            a: (p1.x - p0.x + gNorm * p1.x) / width,
            b: (p3.x - p0.x + hNorm * p3.x) / height,
            c: p0.x,
            d: (p1.y - p0.y + gNorm * p1.y) / width,
            e: (p3.y - p0.y + hNorm * p3.y) / height,
            f: p0.y,
            // CSS operates in local element pixels, so perspective terms scale with source width/height.
            g: gNorm / width,
            h: hNorm / height
        };
    }

    function projectWallPoint(quad, u, v) {
        // Project a normalized (u,v) point onto the detected wall plane, not by bilinear interpolation.
        const H = solveHomography(1, 1, quad);
        const denominator = H.g * u + H.h * v + 1;
        return {
            x: (H.a * u + H.b * v + H.c) / denominator,
            y: (H.d * u + H.e * v + H.f) / denominator
        };
    }

    function homographyForRect(width, height, quad) {
        const H = solveHomography(width, height, quad);
        // CSS matrix3d uses column-major ordering; these values represent a 2D projective transform.
        return `matrix3d(${H.a},${H.d},0,${H.g},${H.b},${H.e},0,${H.h},0,0,1,0,${H.c},${H.f},0,1)`;
    }

    function analyzeAmbientLight(image, pointsNorm) {
        try {
            const canvas = imageToSmallCanvas(image, 220);
            const ctx = canvas.getContext('2d', { willReadFrequently: true });
            const data = ctx.getImageData(0, 0, canvas.width, canvas.height).data;
            const q = pointsNorm;
            const center = interpolateQuad(q, 0.5, 0.55);
            const left = interpolateQuad(q, 0.15, 0.35);
            const right = interpolateQuad(q, 0.85, 0.35);
            function sample(p) {
                const x = clamp(Math.round(p.x * (canvas.width - 1)), 0, canvas.width - 1);
                const y = clamp(Math.round(p.y * (canvas.height - 1)), 0, canvas.height - 1);
                let total = 0, count = 0;
                for (let oy = -3; oy <= 3; oy += 1) for (let ox = -3; ox <= 3; ox += 1) {
                    const xx = clamp(x + ox, 0, canvas.width - 1), yy = clamp(y + oy, 0, canvas.height - 1);
                    const i = (yy * canvas.width + xx) * 4;
                    total += data[i] * 0.299 + data[i + 1] * 0.587 + data[i + 2] * 0.114;
                    count++;
                }
                return total / count;
            }
            const lc = sample(left), rc = sample(right), cc = sample(center);
            const brightness = clamp(0.78 + (cc / 255) * 0.34, 0.78, 1.12);
            // Shadow falls away from the brighter side.
            const shadowX = lc > rc + 8 ? 11 : (rc > lc + 8 ? -11 : 5);
            const shadowY = cc > 175 ? 11 : 7;
            return { brightness, shadowX, shadowY, ambient: cc };
        } catch (_) {
            return { brightness: 0.94, shadowX: 7, shadowY: 8, ambient: 120 };
        }
    }

    function init(root) {
        if (!root || root.dataset.iaWallPreviewReady === '1') return null;
        root.dataset.iaWallPreviewReady = '1';
        const roomInput = root.querySelector('[data-wall-room-input]');
        const artInput = root.querySelector('[data-wall-art-input]');
        const stage = root.querySelector('[data-wall-stage]');
        const roomImage = root.querySelector('[data-wall-room-image]');
        const frame = root.querySelector('[data-wall-art-frame]');
        const artImage = root.querySelector('[data-wall-art-image]');
        const autoButton = root.querySelector('[data-wall-auto-fit]');
        const tuneButton = root.querySelector('[data-wall-fine-tune]');
        const resetButton = root.querySelector('[data-wall-reset]');
        const status = root.querySelector('[data-wall-status]');
        const handlesLayer = root.querySelector('[data-wall-handles]');
        const handles = handlesLayer ? Array.from(handlesLayer.querySelectorAll('[data-wall-corner]')) : [];
        if (!stage || !roomImage || !frame || !artImage || !autoButton || !status) {
            console.warn('InkAura Wall Preview: required data attributes are missing.', root);
            return null;
        }

        const state = {
            roomObjectUrl: null,
            artObjectUrl: null,
            wallQuadNorm: null,
            frameQuadPx: null,
            fitted: false,
            fineTune: false,
            sourceAspect: 1,
            lastMethod: '',
            lastConfidence: 0,
            resizeObserver: null,
        };

        function setStatus(message, kind) {
            status.textContent = message;
            status.dataset.state = kind || 'info';
        }

        function stageDimensions() {
            const rect = stage.getBoundingClientRect();
            return { width: rect.width, height: rect.height };
        }

        function ensureFrameMarkup() {
            if (frame.querySelector('img')) {
                frameImageSync();
                return;
            }
            const mat = document.createElement('div');
            mat.className = 'ia-wall-frame__mat';
            mat.appendChild(artImage);
            frame.replaceChildren(mat);
        }

        function frameImageSync() {
            if (!frame.contains(artImage)) {
                const mat = frame.querySelector('.ia-wall-frame__mat') || document.createElement('div');
                mat.className = 'ia-wall-frame__mat';
                mat.appendChild(artImage);
                frame.replaceChildren(mat);
            }
        }

        function clearFrameTransform() {
            frame.style.transform = 'none';
            frame.style.left = '50%';
            frame.style.top = '40%';
            frame.style.width = 'min(36%, 320px)';
            frame.style.height = 'auto';
            frame.style.aspectRatio = String(state.sourceAspect || 1);
            frame.style.visibility = 'visible';
        }

        function setImage(imageEl, object) {
            if (object && object.url) imageEl.src = object.url;
        }

        async function setRoomFile(file) {
            const obj = await imageFromFile(file);
            if (state.roomObjectUrl) state.roomObjectUrl();
            state.roomObjectUrl = obj.revoke;
            roomImage.src = obj.url;
            roomImage.onload = () => {
                stage.classList.add('has-room');
                if (!state.fitted) setStatus('Room photo ready. Choose artwork, then tap AI Auto-Fit on Wall.', 'success');
            };
        }

        async function setArtFile(file) {
            const obj = await imageFromFile(file);
            if (state.artObjectUrl) state.artObjectUrl();
            state.artObjectUrl = obj.revoke;
            artImage.src = obj.url;
            artImage.onload = () => {
                state.sourceAspect = artImage.naturalWidth / Math.max(1, artImage.naturalHeight);
                stage.classList.add('has-artwork');
                if (state.fitted) applyFitFromWall();
                else setStatus('Artwork ready. Tap AI Auto-Fit on Wall to place it automatically.', 'success');
            };
        }

        function setInitialSrcs() {
            const roomSrc = safeImageUrl(root.dataset.roomSrc || roomImage.getAttribute('src') || '');
            const artSrc = safeImageUrl(root.dataset.artworkSrc || artImage.getAttribute('src') || '');
            if (roomSrc) {
                roomImage.src = roomSrc;
                roomImage.onload = () => stage.classList.add('has-room');
                roomImage.onerror = () => setStatus('Could not load the room image. Please upload it again.', 'error');
            }
            if (artSrc) {
                artImage.src = artSrc;
                artImage.onload = () => {
                    state.sourceAspect = artImage.naturalWidth / Math.max(1, artImage.naturalHeight);
                    stage.classList.add('has-artwork');
                };
                artImage.onerror = () => setStatus('Could not load the artwork image. Please select it again.', 'error');
            }
        }

        function showHandles() {
            if (!handlesLayer || !state.frameQuadPx) return;
            handlesLayer.hidden = !state.fineTune;
            if (!state.fineTune) return;
            handles.forEach((handle, index) => {
                const p = state.frameQuadPx[index];
                handle.style.left = p.x + 'px';
                handle.style.top = p.y + 'px';
            });
        }

        function applyFrameQuad(pointsPx) {
            const dims = stageDimensions();
            if (!dims.width || !dims.height) return;
            const ordered = pointsPx.map(p => ({ x: clamp(p.x, 0, dims.width), y: clamp(p.y, 0, dims.height) }));
            const aspect = Math.max(0.2, Math.min(5, state.sourceAspect || 1));
            let actualW = Math.max(30, Math.min(dims.width * 0.42, 420));
            let actualH = actualW / aspect;
            if (actualH > dims.height * 0.82) {
                actualH = Math.max(30, dims.height * 0.82);
                actualW = actualH * aspect;
            }
            if (actualW > dims.width * 0.82) {
                actualW = Math.max(30, dims.width * 0.82);
                actualH = actualW / aspect;
            }
            frame.style.width = actualW + 'px';
            frame.style.height = actualH + 'px';
            frame.style.left = '0px';
            frame.style.top = '0px';
            frame.style.transformOrigin = '0 0';
            frame.style.visibility = 'visible';
            frame.style.setProperty('--ia-art-brightness', String((state.ambient && state.ambient.brightness) || 0.95));
            frame.style.setProperty('--ia-shadow-x', ((state.ambient && state.ambient.shadowX) || 7) + 'px');
            frame.style.setProperty('--ia-shadow-y', ((state.ambient && state.ambient.shadowY) || 8) + 'px');
            frame.style.transform = homographyForRect(actualW, actualH, ordered);
            state.frameQuadPx = ordered;
            state.fitted = true;
            stage.classList.add('is-fitted');
            showHandles();
        }

        function applyFitFromWall() {
            if (!state.wallQuadNorm || !roomImage.naturalWidth || !artImage.naturalWidth) return;
            const { width, height } = stageDimensions();
            if (!width || !height) return;
            const q = state.wallQuadNorm;
            const topWidth = Math.hypot((q[1].x - q[0].x) * width, (q[1].y - q[0].y) * height);
            const bottomWidth = Math.hypot((q[2].x - q[3].x) * width, (q[2].y - q[3].y) * height);
            const leftHeight = Math.hypot((q[3].x - q[0].x) * width, (q[3].y - q[0].y) * height);
            const rightHeight = Math.hypot((q[2].x - q[1].x) * width, (q[2].y - q[1].y) * height);
            const avgWallWidth = (topWidth + bottomWidth) / 2;
            const avgWallHeight = (leftHeight + rightHeight) / 2;
            const artWidthPx = avgWallWidth * 0.34;
            const artHeightPx = artWidthPx / Math.max(0.2, Math.min(5, state.sourceAspect || 1));
            const vSpan = clamp(artHeightPx / Math.max(1, avgWallHeight), 0.14, 0.70);
            const uSpan = clamp(artWidthPx / Math.max(1, avgWallWidth), 0.20, 0.48);
            let v0 = 0.43 - vSpan / 2;
            let v1 = 0.43 + vSpan / 2;
            if (v0 < 0.06) { v1 += (0.06 - v0); v0 = 0.06; }
            if (v1 > 0.94) { v0 -= (v1 - 0.94); v1 = 0.94; }
            const u0 = 0.5 - uSpan / 2, u1 = 0.5 + uSpan / 2;
            const normalizedFrame = [
                interpolateQuad(q, u0, v0), interpolateQuad(q, u1, v0),
                interpolateQuad(q, u1, v1), interpolateQuad(q, u0, v1)
            ];
            const framePointsPx = roomPixelPoints(normalizedFrame, width, height);
            state.ambient = analyzeAmbientLight(roomImage, normalizedFrame);
            applyFrameQuad(framePointsPx);
        }

        async function autoFit() {
            if (!roomImage.complete || !roomImage.naturalWidth) {
                setStatus('Please upload/select a room photo first.', 'error');
                return;
            }
            if (!artImage.complete || !artImage.naturalWidth) {
                setStatus('Please upload/select an artwork image first.', 'error');
                return;
            }
            autoButton.disabled = true;
            autoButton.setAttribute('aria-busy', 'true');
            setStatus('Analysing the wall and room edges…', 'working');
            try {
                let result;
                try {
                    const cv = await loadOpenCv(root.dataset.opencvSrc || DEFAULT_OPENCV_SRC, 10000);
                    result = cvDetectWall(roomImage, cv);
                } catch (cvError) {
                    result = heuristicDetectWall(roomImage);
                    result.note = 'OpenCV unavailable; using a fast geometric estimate. Drag the corner handles if needed.';
                }
                state.wallQuadNorm = orderQuad(result.quad);
                state.lastMethod = result.method;
                state.lastConfidence = result.confidence;
                applyFitFromWall();
                if (result.confidence < 0.58) {
                    setStatus('Auto-fit applied using an estimated wall area. Tap “Fine-tune corners” to correct the frame if needed.', 'warning');
                } else {
                    setStatus('Auto-fit complete using ' + result.method + '. Check the frame placement before ordering.', 'success');
                }
                if (result.note) root.dataset.wallFitNote = result.note;
            } catch (error) {
                console.error('InkAura wall auto-fit failed:', error);
                setStatus('Auto-fit could not determine a stable wall. Upload a clearer room photo and try again, or position the four corners manually after loading.', 'error');
            } finally {
                autoButton.disabled = false;
                autoButton.removeAttribute('aria-busy');
            }
        }

        function toggleFineTune() {
            if (!state.fitted) {
                setStatus('Tap AI Auto-Fit on Wall first.', 'warning');
                return;
            }
            state.fineTune = !state.fineTune;
            if (handlesLayer) handlesLayer.hidden = !state.fineTune;
            if (tuneButton) {
                tuneButton.setAttribute('aria-pressed', state.fineTune ? 'true' : 'false');
                tuneButton.textContent = state.fineTune ? '✓ Finish corner adjustment' : 'Adjust frame corners';
            }
            showHandles();
        }

        function bindCornerDragging() {
            handles.forEach((handle, index) => {
                handle.addEventListener('pointerdown', event => {
                    if (!state.fineTune || !state.frameQuadPx) return;
                    event.preventDefault();
                    handle.setPointerCapture(event.pointerId);
                    const move = e => {
                        const rect = stage.getBoundingClientRect();
                        state.frameQuadPx[index] = {
                            x: clamp(e.clientX - rect.left, 0, rect.width),
                            y: clamp(e.clientY - rect.top, 0, rect.height)
                        };
                        applyFrameQuad(state.frameQuadPx);
                        state.fineTune = true;
                        if (handlesLayer) handlesLayer.hidden = false;
                        showHandles();
                    };
                    const end = () => {
                        handle.removeEventListener('pointermove', move);
                        handle.removeEventListener('pointerup', end);
                        handle.removeEventListener('pointercancel', end);
                    };
                    handle.addEventListener('pointermove', move);
                    handle.addEventListener('pointerup', end, { once: true });
                    handle.addEventListener('pointercancel', end, { once: true });
                });
            });
        }

        function reset() {
            state.wallQuadNorm = null;
            state.frameQuadPx = null;
            state.fitted = false;
            state.fineTune = false;
            stage.classList.remove('is-fitted');
            frame.style.transform = 'none';
            frame.style.left = '50%';
            frame.style.top = '40%';
            frame.style.transformOrigin = '0 0';
            frame.style.width = 'min(36%, 320px)';
            frame.style.height = 'auto';
            frame.style.aspectRatio = String(state.sourceAspect || 1);
            if (handlesLayer) handlesLayer.hidden = true;
            if (tuneButton) {
                tuneButton.setAttribute('aria-pressed', 'false');
                tuneButton.textContent = 'Adjust frame corners';
            }
            setStatus('Upload a room photo and artwork, then tap AI Auto-Fit on Wall.', 'info');
        }

        if (roomInput) roomInput.addEventListener('change', async () => {
            const file = roomInput.files && roomInput.files[0];
            if (!file) return;
            try { await setRoomFile(file); reset(); setStatus('Room photo loaded. Select artwork and tap AI Auto-Fit on Wall.', 'success'); }
            catch (error) { setStatus(error.message, 'error'); }
        });
        if (artInput) artInput.addEventListener('change', async () => {
            const file = artInput.files && artInput.files[0];
            if (!file) return;
            try { await setArtFile(file); if (state.wallQuadNorm) applyFitFromWall(); }
            catch (error) { setStatus(error.message, 'error'); }
        });
        autoButton.addEventListener('click', autoFit);
        if (tuneButton) tuneButton.addEventListener('click', toggleFineTune);
        if (resetButton) resetButton.addEventListener('click', reset);
        bindCornerDragging();
        setInitialSrcs();
        clearFrameTransform();

        if (window.ResizeObserver) {
            state.resizeObserver = new ResizeObserver(() => {
                if (state.fitted && state.wallQuadNorm) applyFitFromWall();
            });
            state.resizeObserver.observe(stage);
        } else {
            window.addEventListener('resize', () => {
                if (state.fitted && state.wallQuadNorm) applyFitFromWall();
            });
        }

        return { autoFit, reset, state };
    }

    function initAll() {
        document.querySelectorAll('[data-inkaura-wall-preview]').forEach(init);
    }

    window.InkAuraWallPreview = { init, initAll, homographyForRect, projectWallPoint, loadOpenCv };
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initAll);
    else initAll();
})();
