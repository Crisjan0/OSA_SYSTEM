<aside class="w-64 bg-slate-900 text-slate-300 h-screen flex flex-col shrink-0 overflow-hidden">
    <div class="flex items-center justify-center h-16 border-b border-slate-700">
        <div class="flex items-center gap-3">
            <img src="{{ asset('icons/student-affairs-icon.svg') }}" alt="Logo" class="w-9 h-9">
            <div>
                <span class="text-white font-semibold text-sm tracking-wide block leading-tight">NTC Student Affairs</span>
                <span class="text-slate-400 text-xs tracking-wider">SYSTEM</span>
            </div>
        </div>
    </div>

    <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
        <p class="px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Main</p>

        <a href="{{ route('dashboard') }}" @class([
            'flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors',
            'bg-primary-600 text-white' => request()->routeIs('dashboard'),
            'text-slate-400 hover:bg-slate-800 hover:text-white' => !request()->routeIs('dashboard'),
        ])>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m7-7l7 7M4 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            <span class="text-sm font-medium">Dashboard</span>
        </a>

        <p class="px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2 mt-4">Management</p>

        <a href="{{ route('students.index') }}" @class([
            'flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors',
            'bg-primary-600 text-white' => request()->routeIs('students.*'),
            'text-slate-400 hover:bg-slate-800 hover:text-white' => !request()->routeIs('students.*'),
        ])>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 014.5 4.29c0 1.5-.5 3.5-2 5.71V19a1 1 0 01-1 1H9a1 1 0 01-1-1v-4.65C6 12 5.5 10 5.5 8.54a4 4 0 011.5-3.354zM8.5 14.5h7M8.5 12.5h7M8.5 10.5h7"/></svg>
            <span class="text-sm font-medium">Students</span>
        </a>

        <a href="{{ route('violations.index') }}" @class([
            'flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors',
            'bg-primary-600 text-white' => request()->routeIs('violations.*'),
            'text-slate-400 hover:bg-slate-800 hover:text-white' => !request()->routeIs('violations.*'),
        ])>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.774-.833-1.732-.833-2.5 0L3.732 16.5c-.774.833.192 2.5 1.732 2.5z"/></svg>
            <span class="text-sm font-medium">Violation Records</span>
        </a>

        <a href="{{ route('sanction-monitorings.index') }}" @class([
            'flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors',
            'bg-primary-600 text-white' => request()->routeIs('sanction-monitorings.*'),
            'text-slate-400 hover:bg-slate-800 hover:text-white' => !request()->routeIs('sanction-monitorings.*'),
        ])>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
            <span class="text-sm font-medium">Sanction Monitoring</span>
        </a>

        <p class="px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2 mt-4">Configuration</p>


        <a href="{{ route('offense-matrices.index') }}" @class([
            'flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors',
            'bg-primary-600 text-white' => request()->routeIs('offense-matrices.*'),
            'text-slate-400 hover:bg-slate-800 hover:text-white' => !request()->routeIs('offense-matrices.*'),
        ])>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span class="text-sm font-medium">Offense Matrix</span>
        </a>

        <a href="{{ route('reports.monthly') }}" @class([
            'flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors',
            'bg-primary-600 text-white' => request()->routeIs('reports.*'),
            'text-slate-400 hover:bg-slate-800 hover:text-white' => !request()->routeIs('reports.*'),
        ])>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            <span class="text-sm font-medium">Reports</span>
        </a>

        @if(Auth::user()->role === 'admin')
        <p class="px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2 mt-4">Management User Account</p>
            <a href="{{ route('admin.users') }}" @class([
                'flex items-center justify-between px-3 py-2.5 rounded-lg transition-colors',
                'bg-primary-600 text-white' => request()->routeIs('admin.*'),
                'text-slate-400 hover:bg-slate-800 hover:text-white' => !request()->routeIs('admin.*'),
            ])>
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 114.5 4.29c0 1.5-.5 3.5-2 5.71V19a1 1 0 01-1 1H9a1 1 0 01-1-1v-4.65C6 12 5.5 10 5.5 8.54a4 4 0 011.5-3.354zM8.5 14.5h7M8.5 12.5h7M8.5 10.5h7"/></svg>
                    <span class="text-sm font-medium">User Management</span>
                </div>
                @if($pendingCount > 0)
                    <span class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 text-xs font-semibold rounded-full {{ request()->routeIs('admin.*') ? 'bg-white text-primary-600' : 'bg-amber-500 text-white' }}">
                        {{ $pendingCount }}
                    </span>
                @endif
            </a>
        @endif
    </nav>

    <div class="p-3 border-t border-slate-700 space-y-1">
        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            <span class="text-sm font-medium">Profile</span>
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-red-400 hover:bg-red-900/20 hover:text-red-300 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                <span class="text-sm font-medium">Log Out</span>
            </button>
        </form>
    </div>
</aside>
