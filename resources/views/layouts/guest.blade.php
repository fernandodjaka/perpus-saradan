<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'E-Library') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Theme Switcher: di <head> untuk mencegah flash -->
        <script>
            (function () {
                var saved = localStorage.getItem('theme') || 'light';
                if (saved !== 'dark' && saved !== 'light') {
                    saved = 'light';
                }
                function applyTheme(t) {
                    var resolved = t === 'dark' ? 'dark' : 'light';
                    if (resolved === 'dark') {
                        document.documentElement.classList.add('dark');
                    } else {
                        document.documentElement.classList.remove('dark');
                    }
                    document.documentElement.setAttribute('data-theme', resolved);
                }
                applyTheme(saved);
                // Re-apply theme on Livewire page transitions (wire:navigate)
                document.addEventListener('livewire:navigated', function() {
                    var current = localStorage.getItem('theme') || 'light';
                    applyTheme(current);
                });
                window.themeManager = {
                    getTheme: function() { 
                        var t = localStorage.getItem('theme');
                        return (t === 'dark' || t === 'light') ? t : 'light';
                    },
                    setTheme: function(t) {
                        var resolved = t === 'dark' ? 'dark' : 'light';
                        localStorage.setItem('theme', resolved);
                        applyTheme(resolved);
                        window.dispatchEvent(new CustomEvent('theme-changed', { detail: resolved }));
                    }
                };
            })();
        </script>
        <style>
            /* Particle Canvas */
            #particle-canvas {
                position: fixed;
                top: 0; left: 0;
                width: 100%; height: 100%;
                pointer-events: none;
                z-index: 0;
                opacity: 0.4;
            }
            .hero-bg {
                background: radial-gradient(ellipse 80% 60% at 50% -20%, rgba(99, 102, 241, 0.12) 0%, transparent 70%),
                            radial-gradient(ellipse 60% 50% at 80% 80%, rgba(167, 139, 250, 0.08) 0%, transparent 60%);
            }
            html.dark .hero-bg {
                background: radial-gradient(ellipse 80% 60% at 50% -20%, rgba(99, 102, 241, 0.2) 0%, transparent 70%),
                            radial-gradient(ellipse 60% 50% at 80% 80%, rgba(167, 139, 250, 0.12) 0%, transparent 60%);
            }
        </style>
    </head>
    <body class="font-sans text-slate-800 dark:text-slate-100 antialiased min-h-screen relative overflow-hidden bg-slate-50 dark:bg-slate-950 hero-bg">
        <!-- Particle Canvas -->
        <canvas id="particle-canvas" aria-hidden="true"></canvas>

        <!-- Top Header Navigation (Simple Back + Theme Switcher) -->
        <header class="absolute top-0 left-0 right-0 z-50 p-6 flex justify-between items-center max-w-7xl mx-auto">
            <a href="/" wire:navigate class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-indigo-600 dark:text-slate-400 dark:hover:text-indigo-400 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Beranda
            </a>

            <!-- Theme Toggle -->
            <button id="theme-toggle-btn"
                class="relative flex items-center justify-center w-9 h-9 rounded-full border border-slate-200/70 dark:border-slate-700/70 bg-white/80 dark:bg-slate-800/80 hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-500 dark:text-slate-400 transition-all duration-300 hover:scale-110 shadow-sm"
                title="Ganti Tema">
                <svg id="theme-icon-sun" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m0-12.728l.707.707m12.728 12.728l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z"/>
                </svg>
                <svg id="theme-icon-moon" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                </svg>
            </button>
        </header>

        <!-- Main Content Area -->
        <div class="min-h-screen flex flex-col justify-center items-center px-4 pt-16 pb-12 relative z-10">
            
            <div class="w-full sm:max-w-md">
                <!-- Premium Logo Graphic -->
                <div class="flex flex-col items-center mb-8">
                    <a href="/" wire:navigate class="flex items-center gap-3 group">
                        <div class="p-3 bg-gradient-to-tr from-indigo-600 to-violet-600 rounded-2xl text-white shadow-lg shadow-indigo-500/25 group-hover:scale-105 transition-transform duration-300">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                        <div>
                            <span class="font-outfit font-black text-xl tracking-wider text-slate-900 dark:text-white block leading-none">E-LIBRARY</span>
                            <span class="text-[9px] text-indigo-500 dark:text-indigo-400 font-bold uppercase tracking-widest leading-none">SMANSAR</span>
                        </div>
                    </a>
                </div>

                <!-- Glassmorphic Form Container -->
                <div class="glass-panel shadow-2xl border border-white/20 dark:border-white/5 overflow-hidden rounded-3xl p-8 sm:p-10 backdrop-blur-md">
                    {{ $slot }}
                </div>
            </div>
        </div>

        <!-- Particle Script -->
        <script>
        document.addEventListener('DOMContentLoaded', function () {
            /* ----- Theme Toggle ----- */
            var btn = document.getElementById('theme-toggle-btn');
            var sunIcon = document.getElementById('theme-icon-sun');
            var moonIcon = document.getElementById('theme-icon-moon');

            function updateToggleIcon(t) {
                if (t === 'dark') {
                    sunIcon.classList.remove('hidden');
                    moonIcon.classList.add('hidden');
                } else {
                    sunIcon.classList.add('hidden');
                    moonIcon.classList.remove('hidden');
                }
            }

            updateToggleIcon(window.themeManager.getTheme());

            btn.addEventListener('click', function () {
                var next = window.themeManager.getTheme() === 'dark' ? 'light' : 'dark';
                window.themeManager.setTheme(next);
                updateToggleIcon(next);
            });

            /* ----- Particle Canvas ----- */
            var canvas = document.getElementById('particle-canvas');
            var ctx = canvas.getContext('2d');
            var particles = [];
            var PARTICLE_COUNT = 30;

            function resize() {
                canvas.width = window.innerWidth;
                canvas.height = window.innerHeight;
            }
            resize();
            window.addEventListener('resize', resize, { passive: true });

            function randomBetween(a, b) { return a + Math.random() * (b - a); }

            function createParticle() {
                return {
                    x: Math.random() * canvas.width,
                    y: Math.random() * canvas.height,
                    r: randomBetween(1, 2.5),
                    vx: randomBetween(-0.2, 0.2),
                    vy: randomBetween(-0.4, -0.1),
                    alpha: randomBetween(0.1, 0.4),
                    color: ['#6366f1', '#8b5cf6', '#10b981', '#f59e0b', '#ec4899'][Math.floor(Math.random() * 5)]
                };
            }

            for (var i = 0; i < PARTICLE_COUNT; i++) { particles.push(createParticle()); }

            function animateParticles() {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                particles.forEach(function (p, idx) {
                    p.x += p.vx;
                    p.y += p.vy;
                    p.alpha -= 0.0002;

                    if (p.y < -10 || p.alpha <= 0) {
                        particles[idx] = createParticle();
                        particles[idx].y = canvas.height + 10;
                    }

                    ctx.save();
                    ctx.globalAlpha = Math.max(0, p.alpha);
                    ctx.fillStyle = p.color;
                    ctx.beginPath();
                    ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                    ctx.fill();
                    ctx.restore();
                });
                requestAnimationFrame(animateParticles);
            }
            animateParticles();
        });
        </script>
    </body>
</html>
