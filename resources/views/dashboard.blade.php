<x-app-layout>
    <x-slot name="page-title">Dashboard</x-slot>

    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Total Cases</p>
                        <p class="text-3xl font-bold text-slate-900 mt-1">{{ $totalCases }}</p>
                    </div>
                    <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Pending Cases</p>
                        <p class="text-3xl font-bold text-amber-600 mt-1">{{ $pendingCases }}</p>
                    </div>
                    <div class="w-12 h-12 bg-amber-50 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Resolved Cases</p>
                        <p class="text-3xl font-bold text-emerald-600 mt-1">{{ $resolvedCases }}</p>
                    </div>
                    <div class="w-12 h-12 bg-emerald-50 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Repeat Offenders</p>
                        <p class="text-3xl font-bold text-rose-600 mt-1">{{ $repeatOffenders }}</p>
                    </div>
                    <div class="w-12 h-12 bg-rose-50 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.774-.833-1.732-.833-2.5 0L3.732 16.5c-.774.833.192 2.5 1.732 2.5z"/></svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Minor Academic Cases</p>
                <p class="text-2xl font-bold text-slate-900 mt-1">{{ $minorAcademicCases }}</p>
                <div class="mt-3 w-full bg-slate-100 rounded-full h-2">
                    <div class="bg-primary-500 h-2 rounded-full" style="width: {{ $totalCases ? min(($minorAcademicCases / $totalCases) * 100, 100) : 0 }}%"></div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Major Academic Cases</p>
                <p class="text-2xl font-bold text-slate-900 mt-1">{{ $majorAcademicCases }}</p>
                <div class="mt-3 w-full bg-slate-100 rounded-full h-2">
                    <div class="bg-rose-500 h-2 rounded-full" style="width: {{ $totalCases ? min(($majorAcademicCases / $totalCases) * 100, 100) : 0 }}%"></div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Minor College Cases</p>
                <p class="text-2xl font-bold text-slate-900 mt-1">{{ $minorCollegeCases }}</p>
                <div class="mt-3 w-full bg-slate-100 rounded-full h-2">
                    <div class="bg-amber-500 h-2 rounded-full" style="width: {{ $totalCases ? min(($minorCollegeCases / $totalCases) * 100, 100) : 0 }}%"></div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Major College Cases</p>
                <p class="text-2xl font-bold text-slate-900 mt-1">{{ $majorCollegeCases }}</p>
                <div class="mt-3 w-full bg-slate-100 rounded-full h-2">
                    <div class="bg-purple-500 h-2 rounded-full" style="width: {{ $totalCases ? min(($majorCollegeCases / $totalCases) * 100, 100) : 0 }}%"></div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm lg:col-span-2">
                <h3 class="text-base font-semibold text-slate-900 mb-4">Quick Summary</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="bg-slate-50 rounded-lg p-4">
                        <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">Suspended Students</p>
                        <p class="text-xl font-bold text-slate-900 mt-1">{{ $suspendedStudents }}</p>
                    </div>
                    <div class="bg-slate-50 rounded-lg p-4">
                        <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">On Probation</p>
                        <p class="text-xl font-bold text-slate-900 mt-1">{{ $probationStudents }}</p>
                    </div>
                    <div class="bg-slate-50 rounded-lg p-4">
                        <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">Academic Cases</p>
                        <p class="text-xl font-bold text-slate-900 mt-1">{{ $minorAcademicCases + $majorAcademicCases }}</p>
                    </div>
                    <div class="bg-slate-50 rounded-lg p-4">
                        <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">College Cases</p>
                        <p class="text-xl font-bold text-slate-900 mt-1">{{ $minorCollegeCases + $majorCollegeCases }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
                <h3 class="text-base font-semibold text-slate-900 mb-4">Quick Links</h3>
                <div class="space-y-3">
                    <a href="{{ route('students.index') }}" class="flex items-center gap-3 p-3 rounded-lg bg-slate-50 hover:bg-slate-100 transition-colors">
                        <div class="w-8 h-8 bg-primary-100 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 014.5 4.29c0 1.5-.5 3.5-2 5.71V19a1 1 0 01-1 1H9a1 1 0 01-1-1v-4.65C6 12 5.5 10 5.5 8.54a4 4 0 011.5-3.354z"/></svg>
                        </div>
                        <span class="text-sm font-medium text-slate-700">Manage Students</span>
                    </a>
                    <a href="{{ route('violations.create') }}" class="flex items-center gap-3 p-3 rounded-lg bg-slate-50 hover:bg-slate-100 transition-colors">
                        <div class="w-8 h-8 bg-rose-100 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        </div>
                        <span class="text-sm font-medium text-slate-700">Report Violation</span>
                    </a>
                    <a href="{{ route('offense-matrices.index') }}" class="flex items-center gap-3 p-3 rounded-lg bg-slate-50 hover:bg-slate-100 transition-colors">
                        <div class="w-8 h-8 bg-amber-100 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <span class="text-sm font-medium text-slate-700">Configure Offenses</span>
                    </a>
                    <a href="{{ route('reports.monthly') }}" class="flex items-center gap-3 p-3 rounded-lg bg-slate-50 hover:bg-slate-100 transition-colors">
                        <div class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <span class="text-sm font-medium text-slate-700">View Reports</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
