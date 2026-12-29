
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'InkAura Studio') | Timeless Calligraphy</title>
    <meta name="description" content="@yield('meta_description', 'Museum-grade handmade Arabic, Urdu and English calligraphy, AI Aura bespoke design studio, and Live AR Wall Preview at InkAura Studio.')">

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Inter:wght@300;400;500;600;700&family=Amiri:wght@400;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=20261206_2">

    {{-- Laravel Vite Integration --}}
    @vite(['resources/js/app.js'])

    <style>
        html { scroll-behavior: smooth; background: #060908; }
        body {
            margin: 0;
            background: transparent;
            color: #F7F1E3 !important;
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
            position: relative;
        }
        ::selection { background: #D99B26; color: #14110B; }

        .ia-global-aura-bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
            background:
                radial-gradient(62% 72% at 14% 18%, rgba(11, 96, 68, 0.34) 0%, transparent 65%),
                radial-gradient(56% 66% at 86% 24%, rgba(217, 155, 38, 0.24) 0%, transparent 65%),
                radial-gradient(52% 62% at 50% 88%, rgba(29, 78, 216, 0.16) 0%, transparent 65%),
                #060908;
        }

        .ia-bg-photo-layer {
            position: absolute;
            inset: -5%;
            background-size: cover;
            background-position: center;
            opacity: 0;
            animation: iaSlowMotion3D 30s ease-in-out infinite alternate;
            transform-origin: center center;
            filter: saturate(1.22) contrast(1.06);
            transition: opacity 2.4s ease-in-out;
        }

        .ia-bg-photo-layer.active { opacity: 0.34; }

        .ia-bg-color-wash {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(6, 10, 8, 0.62) 0%, rgba(7, 15, 12, 0.56) 55%, rgba(6, 9, 8, 0.70) 100%);
        }

        .ia-bg-islamic-pattern {
            position: absolute;
            inset: -4%;
            opacity: 0.085;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='120' viewBox='0 0 120 120'%3E%3Cg fill='none' stroke='%239A7936' stroke-width='1'%3E%3Cpolygon points='60,8 73,47 112,60 73,73 60,112 47,73 8,60 47,47'/%3E%3Crect x='24' y='24' width='72' height='72' transform='rotate(45 60 60)'/%3E%3Ccircle cx='60' cy='60' r='18' stroke='%230F766E'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 120px 120px;
            animation: iaPatternDrift 48s linear infinite;
        }

        @keyframes iaSlowMotion3D {
            0% { transform: scale(1.02) translate3d(0, 0, 0) rotate(0deg); }
            50% { transform: scale(1.10) translate3d(-1.5%, -1%, 0) rotate(0.6deg); }
            100% { transform: scale(1.06) translate3d(1.5%, 1%, 0) rotate(-0.5deg); }
        }

        @keyframes iaPatternDrift {
            from { background-position: 0 0; }
            to { background-position: 240px 240px; }
        }

        #iaGlobal3DCanvas {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            opacity: 0.7;
        }

        .ia-site-main { position: relative; z-index: 1; min-height: 80vh; }

        .ia-3d-card {
            position: relative;
            transform-style: preserve-3d;
            transition: transform .45s cubic-bezier(0.22, 1, 0.36, 1), border-color .35s ease, box-shadow .35s ease;
            border: 1px solid rgba(229, 185, 92, 0.32);
            background: rgba(11, 19, 16, 0.84);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            box-shadow: 0 18px 44px rgba(0, 0, 0, 0.48);
            color: #F7F1E3;
        }

        .ia-3d-card:hover {
            transform: perspective(1000px) translateY(-6px) rotateX(1.5deg);
            border-color: rgba(244, 206, 106, 0.72);
            box-shadow: 0 26px 56px rgba(0, 0, 0, 0.62);
        }

        .chatbot-icon {
            position: fixed;
            right: 26px;
            bottom: 26px;
            z-index: 1050;
            width: 56px;
            height: 56px;
            border: 1px solid rgba(244,206,106,0.65);
            border-radius: 50%;
            background: linear-gradient(135deg, #0D5E46, #B88322);
            color: #FFFFFF;
            font-size: 20px;
            cursor: pointer;
            display: grid;
            place-items: center;
            box-shadow: 0 14px 34px rgba(0, 0, 0, .48);
            transition: transform .3s ease, box-shadow .3s ease;
        }

        .chatbot-icon:hover {
            transform: translateY(-3px) scale(1.06);
            box-shadow: 0 18px 40px rgba(229, 185, 92, 0.45);
        }

        .ia-chat-drawer {
            position: fixed;
            right: 26px;
            bottom: 94px;
            z-index: 1055;
            width: min(390px, calc(100vw - 24px));
            height: min(540px, calc(100vh - 130px));
            background: rgba(10, 17, 14, 0.96);
            border: 1px solid rgba(229, 185, 92, 0.44);
            backdrop-filter: blur(18px);
            border-radius: 14px;
            box-shadow: 0 28px 70px rgba(0, 0, 0, .65);
            display: none;
            flex-direction: column;
            overflow: hidden;
        }

        .ia-chat-drawer.open { display: flex; }

        .ia-chat-head {
            padding: 15px 18px;
            background: rgba(15, 29, 23, 0.96);
            border-bottom: 1px solid rgba(229, 185, 92, 0.25);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .ia-chat-body {
            flex: 1;
            padding: 16px;
            overflow-y: auto;
            background: rgba(7, 11, 9, 0.85);
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .ia-chat-msg {
            max-width: 88%;
            padding: 11px 14px;
            border-radius: 10px;
            font-size: 13px;
            line-height: 1.6;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .ia-chat-msg.bot {
            background: rgba(16, 32, 26, 0.92);
            border: 1px solid rgba(229, 185, 92, 0.28);
            color: #F7F1E3;
            align-self: flex-start;
        }

        .ia-chat-msg.user {
            background: linear-gradient(135deg, #0D5E46, #B88322);
            color: #FFFFFF;
            align-self: flex-end;
        }

        .ia-chat-foot {
            padding: 12px;
            background: rgba(13, 23, 19, 0.96);
            border-top: 1px solid rgba(229, 185, 92, 0.24);
            display: flex;
            gap: 8px;
        }

        .ia-chat-foot input {
            flex: 1;
            padding: 10px 12px;
            border: 1px solid rgba(229, 185, 92, .35);
            border-radius: 8px;
            font-size: 13px;
            outline: none;
            background: rgba(7, 11, 9, 0.95);
            color: #FFFFFF;
        }

        .ia-chat-foot button {
            padding: 0 16px;
            border: 0;
            border-radius: 8px;
            background: linear-gradient(135deg, #0D5E46, #D4962A);
            color: #FFFFFF;
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .chatbot-icon {
                width: 50px;
                height: 50px;
                right: 14px;
                bottom: 14px;
            }

            .ia-chat-drawer {
                right: 12px;
                bottom: 74px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <div class="ia-global-aura-bg" aria-hidden="true">
        <div class="ia-bg-photo-layer active" style="background-image:url('/images/home/homepage.png');"></div>
        <div class="ia-bg-photo-layer" style="background-image:url('/images/templates/gallery.jpeg');"></div>
        <div class="ia-bg-photo-layer" style="background-image:url('/images/templates/mosque.jpeg');"></div>
        <div class="ia-bg-photo-layer" style="background-image:url('/images/bg.jpeg');"></div>
        <div class="ia-bg-color-wash"></div>
        <div class="ia-bg-islamic-pattern"></div>
        <canvas id="iaGlobal3DCanvas"></canvas>
    </div>

    @include('layouts.header')

    <main class="ia-site-main">
        @yield('content')
    </main>

    @include('layouts.footer')

    <button type="button" id="iaFloatingChatToggle" class="chatbot-icon"
        aria-label="Open InkAura AI Aura Concierge"
        title="Chat with AI Aura">
        <i class="fa-solid fa-wand-magic-sparkles"></i>
    </button>

    <div id="iaFloatingChatDrawer" class="ia-chat-drawer" aria-hidden="true">

        <div class="ia-chat-head">
            <div class="d-flex align-items-center gap-2">
                <span style="width:34px;height:34px;border-radius:50%;background:#141416;color:#E7CE92;display:grid;place-items:center;">
                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                </span>

                <div>
                    <div style="font-family:'Cormorant Garamond',serif;font-weight:700;font-size:1.15rem;color:#FFFFFF;line-height:1;">
                        AI Aura Concierge
                    </div>
                    <small style="color:#6EE7B7;font-size:11px;">
                        ● Online · Bespoke Calligraphy
                    </small>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('ai.studio') }}"
                   style="font-size:11px;font-weight:600;color:#F4CE6A;text-decoration:underline;">
                    Full Studio
                </a>

                <button type="button" id="iaFloatingChatClose"
                    style="border:0;background:transparent;font-size:18px;color:#D4CCBC;cursor:pointer;"
                    aria-label="Close chat">&times;</button>
            </div>
        </div>

        <div id="iaFloatingChatBody" class="ia-chat-body">
            <div class="ia-chat-msg bot">
                Assalam-o-Alaikum. I am <strong>AI Aura</strong>.<br>
                Tell me any verse, name, or quote in Arabic, Urdu, or English to preview a custom calligraphic composition.
            </div>
        </div>

        @auth
            <form id="iaFloatingChatForm" class="ia-chat-foot">
                <input type="text" id="iaFloatingChatInput"
                    placeholder="Describe your custom calligraphy..."
                    autocomplete="off">

                <button type="submit" id="iaFloatingChatSend">
                    <i class="fa-solid fa-paper-plane"></i>
                </button>
            </form>
        @else
            <div class="ia-chat-foot" style="justify-content:space-between;align-items:center;">
                <span style="font-size:12px;color:#D4CCBC;">
                    Sign in to generate AI previews
                </span>

                <a href="{{ route('login') }}"
                   style="padding:7px 14px;border-radius:999px;background:linear-gradient(135deg,#0D5E46,#D4962A);color:#fff;font-size:11px;font-weight:700;letter-spacing:1px;text-transform:uppercase;">
                    Sign In
                </a>
            </div>
        @endauth
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.min.js"></script>
    <script src="{{ asset('js/app.js') }}?v=20261205_4"></script>

    <script>
        (function () {
            const gBgSlides = document.querySelectorAll('.ia-bg-photo-layer');
            let gBgIdx = 0;

            if (gBgSlides.length > 1) {
                setInterval(() => {
                    gBgSlides[gBgIdx].classList.remove('active');
                    gBgIdx = (gBgIdx + 1) % gBgSlides.length;
                    gBgSlides[gBgIdx].classList.add('active');
                }, 7000);
            }

            const gCanvas = document.getElementById('iaGlobal3DCanvas');

            if (gCanvas && typeof THREE !== 'undefined') {
                const scene = new THREE.Scene();
                const camera = new THREE.PerspectiveCamera(
                    45,
                    window.innerWidth / Math.max(1, window.innerHeight),
                    0.1,
                    100
                );

                camera.position.z = 14;

                const renderer = new THREE.WebGLRenderer({
                    canvas: gCanvas,
                    alpha: true,
                    antialias: true
                });

                renderer.setPixelRatio(Math.min(window.devicePixelRatio, 1.5));
                renderer.setSize(window.innerWidth, window.innerHeight, false);

                const spriteCanvas = document.createElement('canvas');
                spriteCanvas.width = 64;
                spriteCanvas.height = 64;

                const sctx = spriteCanvas.getContext('2d');
                const grad = sctx.createRadialGradient(32, 32, 0, 32, 32, 32);

                grad.addColorStop(0, 'rgba(255, 255, 255, 0.95)');
                grad.addColorStop(0.4, 'rgba(255, 255, 255, 0.45)');
                grad.addColorStop(1, 'rgba(255, 255, 255, 0)');

                sctx.fillStyle = grad;
                sctx.fillRect(0, 0, 64, 64);

                const circleTex = new THREE.CanvasTexture(spriteCanvas);
                const count = 65;
                const pos = new Float32Array(count * 3);
                const col = new Float32Array(count * 3);

                const palette = [
                    new THREE.Color(0xC9A44E),
                    new THREE.Color(0x0F766E),
                    new THREE.Color(0x2563EB),
                    new THREE.Color(0xDB2777)
                ];

                for (let i = 0; i < count; i++) {
                    pos[i * 3] = (Math.random() - 0.5) * 24;
                    pos[i * 3 + 1] = (Math.random() - 0.5) * 14;
                    pos[i * 3 + 2] = (Math.random() - 0.5) * 8;

                    const c = palette[i % palette.length];
                    col[i * 3] = c.r;
                    col[i * 3 + 1] = c.g;
                    col[i * 3 + 2] = c.b;
                }

                const geo = new THREE.BufferGeometry();
                geo.setAttribute('position', new THREE.BufferAttribute(pos, 3));
                geo.setAttribute('color', new THREE.BufferAttribute(col, 3));

                const mat = new THREE.PointsMaterial({
                    size: 0.48,
                    map: circleTex,
                    vertexColors: true,
                    transparent: true,
                    depthWrite: false,
                    opacity: 0.58
                });

                const pts = new THREE.Points(geo, mat);
                scene.add(pts);

                const mandalaGroup = new THREE.Group();
                const sqGeo = new THREE.EdgesGeometry(
                    new THREE.BoxGeometry(5.6, 5.6, 0.2)
                );

                const sq1 = new THREE.LineSegments(
                    sqGeo,
                    new THREE.LineBasicMaterial({
                        color: 0xA6843E,
                        transparent: true,
                        opacity: 0.16
                    })
                );

                const sq2 = new THREE.LineSegments(
                    sqGeo,
                    new THREE.LineBasicMaterial({
                        color: 0x0F766E,
                        transparent: true,
                        opacity: 0.14
                    })
                );

                sq2.rotation.z = Math.PI / 4;
                mandalaGroup.add(sq1);
                mandalaGroup.add(sq2);
                mandalaGroup.position.set(4.2, 0.3, -4);
                scene.add(mandalaGroup);

                window.addEventListener('resize', () => {
                    camera.aspect = window.innerWidth / Math.max(1, window.innerHeight);
                    camera.updateProjectionMatrix();
                    renderer.setSize(window.innerWidth, window.innerHeight, false);
                });

                let t = 0;

                (function loop() {
                    requestAnimationFrame(loop);
                    t += 0.004;

                    pts.rotation.y = Math.sin(t * 0.25) * 0.15;
                    pts.position.y = Math.sin(t * 0.4) * 0.22;
                    mandalaGroup.rotation.z += 0.0012;
                    mandalaGroup.rotation.y = Math.sin(t * 0.5) * 0.22;

                    renderer.render(scene, camera);
                })();
            }

            const toggle = document.getElementById('iaFloatingChatToggle');
            const drawer = document.getElementById('iaFloatingChatDrawer');
            const closeBtn = document.getElementById('iaFloatingChatClose');
            const form = document.getElementById('iaFloatingChatForm');
            const input = document.getElementById('iaFloatingChatInput');
            const body = document.getElementById('iaFloatingChatBody');
            const sendBtn = document.getElementById('iaFloatingChatSend');

            if (toggle && drawer) {
                toggle.addEventListener('click', () => {
                    drawer.classList.toggle('open');

                    if (drawer.classList.contains('open') && input) {
                        input.focus();
                    }
                });
            }

            if (closeBtn && drawer) {
                closeBtn.addEventListener('click', () => {
                    drawer.classList.remove('open');
                });
            }

            function appendBubble(text, cls, previewUrl) {
                const div = document.createElement('div');
                div.className = 'ia-chat-msg ' + cls;
                div.textContent = text;

                if (previewUrl) {
                    const img = document.createElement('img');
                    img.src = previewUrl;
                    img.alt = 'AI Aura Preview';
                    img.style.cssText = 'margin-top:8px;width:100%;border-radius:6px;border:1px solid rgba(166,132,62,0.3);';
                    div.appendChild(img);
                }

                body.appendChild(div);
                body.scrollTop = body.scrollHeight;

                return div;
            }

            if (form) {
                form.addEventListener('submit', async (e) => {
                    e.preventDefault();

                    const msg = input.value.trim();

                    if (!msg) return;

                    input.value = '';
                    appendBubble(msg, 'user');

                    const loading = appendBubble('Composing your preview...', 'bot');
                    sendBtn.disabled = true;

                    try {
                        const res = await fetch(@json(route('ai.chat')), {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': @json(csrf_token())
                            },
                            body: JSON.stringify({ message: msg })
                        });

                        const data = await res.json();

                        loading.remove();

                        appendBubble(
                            data.message || 'Done!',
                            'bot',
                            data.preview?.image_url || null
                        );

                    } catch (_) {
                        loading.remove();

                        appendBubble(
                            'Could not connect right now. Please try AI Studio page.',
                            'bot'
                        );

                    } finally {
                        sendBtn.disabled = false;
                        input.focus();
                    }
                });
            }
        })();
    </script>

    @stack('scripts')

</body>
</html>
