<x-app-layout>
    <x-slot name="page-title">Student Discipline Report</x-slot>
    <div class="space-y-6">
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-200 bg-slate-50">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-semibold text-slate-900">Student Information</h2>
                    <a href="{{ route('dashboard') }}" class="text-sm text-primary-600 hover:text-primary-800 font-medium">Back to Dashboard</a>
                </div>
            </div>
            <div class="px-6 py-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div><span class="block text-xs font-medium text-slate-500 uppercase">Student No.</span><span class="text-sm text-slate-900">{{ $student->student_no }}</span></div>
                    <div><span class="block text-xs font-medium text-slate-500 uppercase">Name</span><span class="text-sm text-slate-900">{{ $student->last_name }}, {{ $student->first_name }} {{ $student->middle_name }}</span></div>
                    <div><span class="block text-xs font-medium text-slate-500 uppercase">Program</span><span class="text-sm text-slate-900">{{ $student->program }}</span></div>
                    <div><span class="block text-xs font-medium text-slate-500 uppercase">Year Level</span><span class="text-sm text-slate-900">{{ $student->year_level }}</span></div>
                    <div><span class="block text-xs font-medium text-slate-500 uppercase">Section</span><span class="text-sm text-slate-900">{{ $student->section }}</span></div>
                    <div><span class="block text-xs font-medium text-slate-500 uppercase">Adviser</span><span class="text-sm text-slate-900">{{ $student->adviser }}</span></div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-200 bg-slate-50">
                <h2 class="text-base font-semibold text-slate-900">Violation History</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Case No.</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Violation</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Category</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Offense</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Sanction</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($violations as $v)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4 font-mono text-xs text-slate-600">{{ $v->case_no }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $v->date_of_incident->format('Y-m-d') }}</td>
                                <td class="px-6 py-4 font-medium text-slate-900">{{ $v->specific_violation }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $v->violation_category }} - {{ $v->violation_type }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $v->current_offense_number }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $v->assigned_sanction }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $v->status }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-6 py-12 text-center text-slate-500">No violation records found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-200 bg-slate-50">
                <h2 class="text-base font-semibold text-slate-900">Current Standing</h2>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                    <div class="border border-slate-200 rounded-lg p-4">
                        <span class="block text-xs font-medium text-slate-500 uppercase">Total Minor Academic</span>
                        <span class="text-xl font-bold text-slate-900">{{ $totalMinorAcademic }}</span>
                    </div>
                    <div class="border border-slate-200 rounded-lg p-4">
                        <span class="block text-xs font-medium text-slate-500 uppercase">Total Major Academic</span>
                        <span class="text-xl font-bold text-slate-900">{{ $totalMajorAcademic }}</span>
                    </div>
                    <div class="border border-slate-200 rounded-lg p-4">
                        <span class="block text-xs font-medium text-slate-500 uppercase">Total Minor College</span>
                        <span class="text-xl font-bold text-slate-900">{{ $totalMinorCollege }}</span>
                    </div>
                    <div class="border border-slate-200 rounded-lg p-4">
                        <span class="block text-xs font-medium text-slate-500 uppercase">Total Major College</span>
                        <span class="text-xl font-bold text-slate-900">{{ $totalMajorCollege }}</span>
                    </div>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="border border-slate-200 rounded-lg p-4">
                        <span class="block text-xs font-medium text-slate-500 uppercase">Total Violations</span>
                        <span class="text-xl font-bold text-slate-900">{{ $totalViolations }}</span>
                    </div>
                    <div class="border border-slate-200 rounded-lg p-4">
                        <span class="block text-xs font-medium text-slate-500 uppercase">Disciplinary Standing</span>
                        <span class="text-xl font-bold
                            @switch($currentStanding)
                                @case('Good Standing') text-emerald-600 @break
                                @case('Probation') text-amber-600 @break
                                @case('Suspended') text-rose-600 @break
                            @endswitch
                        ">{{ $currentStanding }}</span>
                    </div>
                    <div class="border border-slate-200 rounded-lg p-4">
                        <span class="block text-xs font-medium text-slate-500 uppercase">Active Sanctions</span>
                        <span class="text-xl font-bold text-slate-900">{{ $activeSanctions }}</span>
                    </div>
                    <div class="border border-slate-200 rounded-lg p-4">
                        <span class="block text-xs font-medium text-slate-500 uppercase">Remarks</span>
                        <span class="text-sm text-slate-700">{{ $totalViolations == 0 ? 'No infractions recorded.' : ($currentStanding === 'Suspended' ? 'Student is currently suspended.' : 'Student is under monitoring.') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
