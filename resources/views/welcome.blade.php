<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InkAura_Studio | AI Calligraphy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.222.0/build/three.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: linear-gradient(135deg, #0a0a0a, #0f0a0d);
            overflow-x: hidden;
            font-family: 'Segoe UI', 'Roboto', sans-serif;
        }
        .glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .gradient-text {
            background: linear-gradient(45deg, #6366f1, #06b6d4);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .glow {
            text-shadow: 0 0 10px rgba(102, 102, 255, 0.5);
        }
        .glow-pulse {
            animation: pulse 2s infinite alternate;
        }
        @keyframes pulse {
            0% { opacity: 0.8; }
            100% { opacity: 1; }
        }
        .glow-pulse::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            border: 2px solid rgba(102, 102, 255, 0.5);
            animation: pulse 2s infinite alternate;
        }
    </style>
</head>
<body class="bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] text-white">
    <div id="canvas-container"></div>

    <nav class="fixed top-0 w-full bg-[#0a0a0a] bg-opacity-90 backdrop-blur-lg p-6">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <div class="text-3xl font-bold tracking-wide text-purple-400">
                <span class="glow-pulse">InkAura_Studio</span>
            </div>
            <div class="flex space-x-6">
                <a href="#" class="px-4 py-2 rounded-lg hover:bg-indigo-600 hover:text-white transition duration-300">Home</a>
                <a href="#marketplace" class="px-4 py-2 rounded-lg hover:bg-indigo-600 hover:text-white transition duration-300">Marketplace</a>
                <a href="#gallery" class="px-4 py-2 rounded-lg hover:bg-amber-600 hover:text-white transition duration-300">Gallery</a>
                <a href="#gallery" class="px-4 py-2 rounded-lg hover:bg-amber-600 hover:text-white transition duration-300">Gallery</a>
            </div>
        </div>
    </nav>

    <div class="relative h-screen">
        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-90"></div>

        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-70">
            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-60">
                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-40">
                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-20">
                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-10">
                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5">
                                            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] to-[#0f0a0d] opacity-5"