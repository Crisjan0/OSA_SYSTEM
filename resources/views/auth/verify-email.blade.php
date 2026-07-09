<x-guest-layout>
    <div class="text-center">
        {{-- Email Icon --}}
        <div class="mx-auto w-16 h-16 bg-primary-100 rounded-2xl flex items-center justify-center mb-6">
            <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
        </div>

        {{-- Title --}}
        <h2 class="text-xl font-bold text-slate-900 mb-2">Verify Your Email</h2>

        {{-- Description --}}
        <p class="text-sm text-slate-600 mb-6 leading-relaxed">
            {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you?') }}
        </p>

        {{-- Success Message --}}
        @if (session('status') == 'verification-link-sent')
            <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl flex items-center gap-3">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="text-sm">{{ __('A new verification link has been sent to the email address you provided during registration.') }}</span>
            </div>
        @endif

        {{-- Resend Button --}}
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-3 bg-slate-900 border border-transparent rounded-xl font-semibold text-sm text-white hover:bg-slate-800 focus:bg-slate-800 active:bg-slate-950 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 transition-all duration-200">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                {{ __('Resend Verification Email') }}
            </button>
        </form>

        {{-- Divider --}}
        <div class="my-6 border-t border-slate-200"></div>

        {{-- Didn't receive email hint --}}
        <p class="text-xs text-slate-500 mb-4">
            {{ __("Didn't receive the email? Check your spam folder or") }}
        </p>

        {{-- Logout Link --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm font-medium text-primary-600 hover:text-primary-700 underline underline-offset-2 transition-colors">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
