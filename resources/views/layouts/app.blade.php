<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>NTC Student Affairs System</title>
        <meta name="theme-color" content="#1e3a8a">
        <meta name="description" content="NTC Student Affairs Office System">

        {{-- PWA Meta Tags --}}
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
        <meta name="apple-mobile-web-app-title" content="NTC SA">
        <meta name="application-name" content="NTC Student Affairs">
        <meta name="msapplication-TileColor" content="#1e3a8a">
        <meta name="msapplication-tap-highlight" content="no">

        {{-- Favicon --}}
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <link rel="apple-touch-icon" href="{{ asset('favicon.svg') }}">
        <link rel="manifest" href="{{ asset('manifest.json') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600;700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>[x-cloak] { display: none !important; }</style>

        {{-- Service Worker Registration --}}
        <script>
            if ('serviceWorker' in navigator) {
                window.addEventListener('load', () => {
                    navigator.serviceWorker.register('/sw.js')
                        .then((registration) => {
                            console.log('ServiceWorker registered:', registration.scope);
                        })
                        .catch((error) => {
                            console.log('ServiceWorker registration failed:', error);
                        });
                });
            }
        </script>
    </head>
    <body class="font-sans antialiased bg-slate-50 text-slate-800">
        <div data-global-loading class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-slate-950/25 px-4 backdrop-blur-sm">
            <div class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-white px-4 py-3 shadow-lg">
                <svg class="h-5 w-5 animate-spin text-slate-700" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                </svg>
                <span class="text-sm font-medium text-slate-700">Loading...</span>
            </div>
        </div>

    <div class="flex h-screen overflow-hidden">
        @include('layouts.sidebar')

        <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
            <header class="bg-white border-b border-slate-200 z-10">
                <div class="flex items-center justify-between px-6 py-4">
                    <div>
                        @php
                            $pageTitle = match(true) {
                                request()->routeIs('dashboard') => 'Dashboard',
                                request()->routeIs('students.*') => 'Students',
                                request()->routeIs('violations.*') => 'Violation Records',
                                request()->routeIs('sanction-monitorings.*') => 'Sanction Monitoring',
                                request()->routeIs('offense-matrices.*') => 'Offense Matrix',
                                request()->routeIs('reports.*') => 'Reports',
                                request()->routeIs('profile.*') => 'Profile',
                                default => 'Dashboard',
                            };
                        @endphp
                        <h1 class="text-lg font-semibold text-slate-900">
                            {{ $pageTitle }}
                        </h1>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="hidden md:flex items-center gap-2 text-sm text-slate-600">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            <span>{{ Auth::user()->name ?? 'Admin' }}</span>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-6">
                @if(session('success'))
                    <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl flex items-start gap-3">
                        <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="text-sm font-medium">{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-800 rounded-xl flex items-start gap-3">
                        <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="text-sm font-medium">{{ session('error') }}</span>
                    </div>
                @endif

                {{ $slot }}
            </main>

            <footer class="px-6 py-4 border-t border-slate-200 bg-white">
                <p class="text-xs text-slate-500 text-center">Student Violation Monitoring System &copy; {{ date('Y') }}</p>
            </footer>
        </div>
    </div>
</body>
</html>
