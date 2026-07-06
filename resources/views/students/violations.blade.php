<x-app-layout>
    <x-slot name="page-title">Violation History</x-slot>
    <div class="space-y-6">
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-200 bg-slate-50">
                <div class="flex items-start justify-between">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900">Student Profile</h2>
                        <div class="mt-3 grid grid-cols-2 md:grid-cols-3 gap-4 text-sm">
                            <div><span class="block text-xs text-slate-500">Student No.</span><span class="font-medium text-slate-900">{{ $student->student_no }}</span></div>
                            <div><span class="block text-xs text-slate-500">Name</span><span class="font-medium text-slate-900">{{ $student->last_name }}, {{ $student->first_name }} {{ $student->middle_name }}</span></div>
                            <div><span class="block text-xs text-slate-500">Program</span><span class="font-medium text-slate-900">{{ $student->program }}</span></div>
                            <div><span class="block text-xs text-slate-500">Year Level</span><span class="font-medium text-slate-900">{{ $student->year_level }}</span></div>
                            <div><span class="block text-xs text-slate-500">Section</span><span class="font-medium text-slate-900">{{ $student->section }}</span></div>
                            <div><span class="block text-xs text-slate-500">Adviser</span><span class="font-medium text-slate-900">{{ $student->adviser }}</span></div>
                        </div>
                        <div class="mt-4 flex gap-3">
                            <a href="{{ route('students.index') }}" class="text-slate-600 hover:text-slate-900 text-sm font-medium">Back to List</a>
                            <a href="{{ route('violations.create') }}" class="inline-flex items-center gap-1 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium py-2 px-4 rounded-lg shadow-sm transition-colors">Report Violation</a>
                            <a href="{{ route('reports.student', $student->id) }}" class="inline-flex items-center gap-1 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium py-2 px-4 rounded-lg shadow-sm transition-colors">Full Report</a>
                        </div>
                    </div>
                </div>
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
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @if($v->current_offense_number == '1st') bg-blue-100 text-blue-800
                                        @elseif($v->current_offense_number == '2nd') bg-amber-100 text-amber-800
                                        @elseif($v->current_offense_number == '3rd') bg-orange-100 text-orange-800
                                        @elseif($v->current_offense_number == '4th') bg-red-100 text-red-800
                                        @else bg-rose-100 text-rose-800 @endif
                                    ">{{ $v->current_offense_number }}</span>
                                </td>
                                <td class="px-6 py-4 text-slate-600">{{ $v->assigned_sanction }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $v->status }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-6 py-12 text-center text-slate-500">This student has no violation records.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
