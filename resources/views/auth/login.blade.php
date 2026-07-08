<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} - Sign In</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600;700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            @keyframes fade-in-up {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .animate-fade-in-up {
                animation: fade-in-up 0.6s ease-out forwards;
            }
            @keyframes float {
                0%, 100% { transform: translateY(0); }
                50% { transform: translateY(-10px); }
            }
            .animate-float {
                animation: float 3s ease-in-out infinite;
            }
            @keyframes float-delayed {
                0%, 100% { transform: translateY(0); }
                50% { transform: translateY(-8px); }
            }
            .animate-float-delayed {
                animation: float-delayed 4s ease-in-out infinite;
                animation-delay: 1s;
            }
        </style>
    </head>
    <body class="font-sans antialiased bg-white">
        <div class="min-h-screen flex flex-col lg:flex-row">

            {{-- Left Panel: Branding --}}
            <div class="relative lg:w-[45%] bg-slate-900 flex items-center justify-center p-8 lg:p-12 overflow-hidden">
                {{-- Background Image --}}
                <div class="absolute inset-0 bg-cover bg-center bg-no-repeat" style="background-image: url('{{ asset('image/northlink.jpg') }}'); filter: brightness(0.4) saturate(0.8);"></div>

                {{-- Heavy Dark Overlay --}}
                <div class="absolute inset-0 bg-slate-900/70"></div>

                {{-- Gradient Overlay --}}
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/50 to-primary-900/30"></div>

                {{-- Content --}}
                <div class="relative z-10 text-center lg:text-left max-w-md">
                    {{-- Logo/Icon --}}
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-primary-600 rounded-2xl mb-8 animate-float">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>

                    {{-- Title --}}
                    <h1 class="text-3xl lg:text-4xl font-bold text-white mb-4 animate-fade-in-up">
                        Student Affairs System
                    </h1>

                    {{-- Tagline --}}
                    <p class="text-slate-400 text-lg mb-8 animate-fade-in-up" style="animation-delay: 0.1s;">
                        Manage student violations and disciplinary records efficiently.
                    </p>

                    {{-- Feature highlights --}}
                    <div class="space-y-4 animate-fade-in-up" style="animation-delay: 0.2s;">
                        <div class="flex items-center gap-3 text-slate-300">
                            <div class="flex-shrink-0 w-10 h-10 bg-slate-800 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <span class="text-sm">Track violations and offenses</span>
                        </div>

                        <div class="flex items-center gap-3 text-slate-300">
                            <div class="flex-shrink-0 w-10 h-10 bg-slate-800 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                            </div>
                            <span class="text-sm">Generate detailed reports</span>
                        </div>

                        <div class="flex items-center gap-3 text-slate-300">
                            <div class="flex-shrink-0 w-10 h-10 bg-slate-800 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 114.5 4.29c0 1.5-.5 3.5-2 5.71V19a1 1 0 01-1 1H9a1 1 0 01-1-1v-4.65C6 12 5.5 10 5.5 8.54a4 4 0 011.5-3.354zM8.5 14.5h7M8.5 12.5h7M8.5 10.5h7" />
                                </svg>
                            </div>
                            <span class="text-sm">Monitor student records</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Panel: Login --}}
            <div class="flex-1 flex items-center justify-center p-8 lg:p-12">
                <div class="w-full max-w-md animate-fade-in-up" style="animation-delay: 0.3s;">
                    {{-- Mobile header --}}
                    <div class="lg:hidden text-center mb-8">
                        <div class="inline-flex items-center justify-center w-12 h-12 bg-primary-600 rounded-xl mb-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                    </div>

                    {{-- Welcome text --}}
                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-slate-900 mb-2">Sign in to your account</h2>
                    </div>

                    {{-- Error Message --}}
                    @if(session('error'))
                        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl flex items-center gap-3">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="text-sm">{{ session('error') }}</span>
                        </div>
                    @endif

                    {{-- Google Sign In Button --}}
                    <a href="{{ route('google.redirect') }}"
                        class="group relative w-full flex items-center justify-center gap-3 py-3.5 px-6 border border-slate-200 rounded-xl text-sm font-medium text-slate-700 bg-white hover:bg-slate-50 hover:border-slate-300 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-all duration-200">
                        <svg class="w-5 h-5" viewBox="0 0 24 24">
                            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 0 1-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z"/>
                            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                        </svg>
                        <span class="group-hover:text-slate-900 transition-colors">Sign in with Google</span>
                        <svg class="absolute right-4 w-4 h-4 text-slate-400 group-hover:text-slate-600 group-hover:translate-x-0.5 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>

                    {{-- Divider --}}
                    <div class="mt-8 pt-6 border-t border-slate-100">
                        <div class="flex items-start gap-2 justify-center">
                            <svg class="w-4 h-4 text-amber-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            <p class="text-xs text-slate-500 text-center leading-relaxed">
                                Only the <span class="font-semibold text-slate-600">Office of Student Affairs</span> is authorized to use this system. Unauthorized access is strictly prohibited.
                            </p>
                        </div>
                    </div>

                    {{-- Footer --}}
                    <div class="mt-6 text-center">
                        <p class="text-xs text-slate-400">
                            Student Violation Monitoring System &copy; {{ date('Y') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
