<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'E-Library SMANSAR') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,300;0,14..32,400;0,14..32,500;0,14..32,600;0,14..32,700;0,14..32,800&family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Theme flash prevention -->
        <script>
            (function () {
                var saved = localStorage.getItem('theme') || 'light';
                if (saved !== 'dark' && saved !== 'light') { saved = 'light'; }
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
    </head>

    <body class="font-sans antialiased bg-slate-100 dark:bg-slate-950 text-slate-900 dark:text-slate-100">
        @if(auth()->check() && auth()->user()->isAdmin())
            {{-- ===== ADMIN LAYOUT ===== --}}
            <div x-data="{ open: false }" class="min-h-screen flex flex-row bg-slate-100 dark:bg-slate-950">

                <!-- Sidebar (desktop sticky + mobile drawer inside) -->
                <livewire:layout.navigation />

                <!-- Main Content -->
                <div class="flex-1 flex flex-col min-w-0 bg-slate-100 dark:bg-slate-950">

                    <!-- Page Header (when $header slot provided) -->
                    @if (isset($header))
                        <header class="page-header-premium sticky top-0 z-30">
                            <div class="flex items-center justify-between">
                                <div>
                                    {{ $header }}
                                </div>
                                <!-- Breadcrumb time indicator -->
                                <div class="hidden lg:flex items-center gap-2 text-xs font-semibold text-slate-400 dark:text-slate-500">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span id="live-time">{{ now()->format('H:i') }} WIB</span>
                                </div>
                            </div>
                        </header>
                    @endif

                    <!-- Page Content -->
                    <main class="flex-1 p-5 md:p-7 page-enter">
                        {{ $slot }}
                    </main>
                </div>
            </div>

            <script>
                // Update live clock
                (function() {
                    function pad(n) { return n < 10 ? '0' + n : n; }
                    function tick() {
                        var el = document.getElementById('live-time');
                        if (el) {
                            var d = new Date();
                            el.textContent = pad(d.getHours()) + ':' + pad(d.getMinutes()) + ' WIB';
                        }
                    }
                    setInterval(tick, 30000);
                })();
            </script>

        @else
            {{-- ===== STUDENT LAYOUT ===== --}}
            <div x-data="{ open: false }" class="min-h-screen bg-slate-50 dark:bg-slate-950">
                <livewire:layout.navigation />

                @if (isset($header))
                    <header class="bg-white dark:bg-slate-900 border-b border-slate-100 dark:border-slate-800">
                        <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endif

                <main>
                    {{ $slot }}
                </main>
            </div>
        @endif
    </body>
</html>
