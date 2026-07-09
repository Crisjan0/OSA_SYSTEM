<x-app-layout>
    <x-slot name="page-title">Student Details</x-slot>
    <div class="max-w-3xl mx-auto">
        {{-- Back Navigation --}}
        <div class="mb-4">
            <a href="{{ route('students.index') }}" class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-slate-700 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Back to Students
            </a>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
            {{-- Header --}}
            <div class="px-6 py-5 border-b border-slate-200">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="flex-shrink-0 w-10 h-10 bg-primary-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <div>
                            <h2 class="text-lg font-semibold text-slate-900">{{ $student->last_name }}, {{ $student->first_name }} {{ $student->middle_name }}</h2>
                            <p class="text-sm text-slate-500 mt-0.5">Student No. {{ $student->student_no }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('students.edit', $student->id) }}" class="inline-flex items-center gap-2 bg-white border border-slate-300 text-slate-700 font-medium py-2 px-4 rounded-lg shadow-sm hover:bg-slate-50 transition-colors text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            Edit
                        </a>
                    </div>
                </div>
            </div>

            <div class="p-6 space-y-6">
                {{-- Student Information --}}
                <div>
                    <h3 class="text-sm font-semibold text-slate-900 mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        Student Information
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="p-3 bg-slate-50 rounded-lg">
                            <p class="text-xs text-slate-500 mb-1">Program</p>
                            <p class="text-sm font-medium text-slate-900">{{ $student->program }}</p>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-lg">
                            <p class="text-xs text-slate-500 mb-1">Year Level</p>
                            <p class="text-sm font-medium text-slate-900">{{ $student->year_level }}</p>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-lg">
                            <p class="text-xs text-slate-500 mb-1">Section</p>
                            <p class="text-sm font-medium text-slate-900">{{ $student->section }}</p>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-lg">
                            <p class="text-xs text-slate-500 mb-1">Adviser</p>
                            <p class="text-sm font-medium text-slate-900">{{ $student->adviser ?? 'N/A' }}</p>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-lg">
                            <p class="text-xs text-slate-500 mb-1">Contact Number</p>
                            <p class="text-sm font-medium text-slate-900">{{ $student->contact_number ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>

                {{-- Divider --}}
                <div class="border-t border-slate-200"></div>

                {{-- Violation Records --}}
                <div>
                    <h3 class="text-sm font-semibold text-slate-900 mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        Violation Records ({{ $student->violationRecords->count() }})
                    </h3>

                    @if($student->violationRecords->isEmpty())
                        <div class="text-center py-8 bg-slate-50 rounded-lg">
                            <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <p class="text-sm text-slate-500">No violation records found.</p>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead class="bg-slate-50 border-b border-slate-200">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-semibold text-slate-500 uppercase">Date</th>
                                        <th class="px-4 py-2 text-left text-xs font-semibold text-slate-500 uppercase">Violation</th>
                                        <th class="px-4 py-2 text-left text-xs font-semibold text-slate-500 uppercase">Type</th>
                                        <th class="px-4 py-2 text-left text-xs font-semibold text-slate-500 uppercase">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200">
                                    @foreach($student->violationRecords->take(5) as $record)
                                        <tr class="hover:bg-slate-50">
                                            <td class="px-4 py-3 text-slate-600">{{ $record->date_of_incident }}</td>
                                            <td class="px-4 py-3 font-medium text-slate-900">{{ $record->specific_violation }}</td>
                                            <td class="px-4 py-3 text-slate-600">{{ $record->violation_type }}</td>
                                            <td class="px-4 py-3">
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-800">{{ $record->status }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if($student->violationRecords->count() > 5)
                            <div class="mt-4 text-center">
                                <a href="{{ route('students.violations', $student->id) }}" class="text-sm font-medium text-primary-600 hover:text-primary-700">View all {{ $student->violationRecords->count() }} violations</a>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
