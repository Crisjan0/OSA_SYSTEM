<x-app-layout>
    <x-slot name="page-title">Violation History</x-slot>
    <div class="max-w-5xl space-y-6">

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
            <div class="px-6 py-5 border-b border-slate-200 bg-slate-50">
                <h2 class="text-base font-semibold text-slate-900">Student Profile</h2>
            </div>
            <div class="px-6 py-5">
                <div class="grid grid-cols-2 md:grid-cols-3 gap-y-4 gap-x-8 text-sm">
                    <div>
                        <p class="text-xs text-slate-500">Student No.</p>
                        <p class="font-medium text-slate-900">{{ $student->student_no }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Name</p>
                        <p class="font-medium text-slate-900">{{ $student->last_name }}, {{ $student->first_name }} {{ $student->middle_name }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Program</p>
                        <p class="font-medium text-slate-900">{{ $student->program }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Year Level</p>
                        <p class="font-medium text-slate-900">{{ $student->year_level }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Section</p>
                        <p class="font-medium text-slate-900">{{ $student->section }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Adviser</p>
                        <p class="font-medium text-slate-900">{{ $student->adviser }}</p>
                    </div>
                </div>
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 mt-5 pt-4 border-t border-slate-100">
                    <a href="{{ route('violations.create', ['student_id' => $student->id]) }}" class="inline-flex items-center justify-center gap-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors order-2 sm:order-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Report Violation
                    </a>
                    <a href="{{ route('reports.student', $student->id) }}" class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors order-3 sm:order-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Full Report
                    </a>
                    <a href="{{ route('students.index') }}" class="inline-flex items-center justify-center gap-2 border border-slate-300 hover:border-slate-400 bg-white text-slate-700 hover:text-slate-900 text-sm font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors order-1 sm:order-3 sm:ml-auto">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        Back to List
                    </a>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
            <div class="px-6 py-5 border-b border-slate-200 bg-slate-50">
                <h2 class="text-base font-semibold text-slate-900">Violation History</h2>
                <p class="text-sm text-slate-500 mt-0.5">{{ $violations->count() }} record(s) found</p>
            </div>
            <div class="px-6 py-5">
                @forelse($violations as $v)
                    <a href="{{ route('violations.show', $v->id) }}" class="flex items-center justify-between px-5 py-4 border border-slate-200 rounded-xl mb-3 hover:bg-primary-50 hover:border-primary-200 hover:shadow-sm transition-all group last:mb-0">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-primary-100 text-primary-700 flex items-center justify-center text-sm font-bold group-hover:bg-primary-200 transition-colors">
                                {{ $loop->iteration }}
                            </div>
                            <div>
                                <p class="font-mono text-sm font-semibold text-slate-900 group-hover:text-primary-700 transition-colors">{{ $v->case_no }}</p>
                                <p class="text-xs text-slate-500 mt-0.5">{{ $v->specific_violation }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="hidden sm:inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                                @switch($v->status)
                                    @case('New Case') bg-gray-100 text-gray-800 @break
                                    @case('Pending Investigation') bg-yellow-100 text-yellow-800 @break
                                    @case('Under Conference') bg-blue-100 text-blue-800 @break
                                    @case('Under Hearing') bg-purple-100 text-purple-800 @break
                                    @case('Resolved') bg-green-100 text-green-800 @break
                                    @case('Closed') bg-gray-100 text-gray-800 @break
                                    @case('Sanction Completed') bg-teal-100 text-teal-800 @break
                                    @default bg-gray-100 text-gray-800 @break
                                @endswitch
                            ">{{ $v->status }}</span>
                            <svg class="w-5 h-5 text-slate-300 group-hover:text-primary-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </div>
                    </a>
                @empty
                    <div class="text-center py-12">
                        <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <p class="text-sm text-slate-500">This student has no violation records.</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</x-app-layout>
