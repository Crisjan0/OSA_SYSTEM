<x-app-layout>
    <x-slot name="page-title">Violation Record Details</x-slot>
    <div class="space-y-6">
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-200 bg-slate-50 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-semibold text-slate-900">Case Details</h2>
                    <p class="text-sm text-slate-500 mt-0.5">Case No.: <span class="font-mono text-slate-700">{{ $violationRecord->case_no }}</span></p>
                </div>
                <div class="flex gap-3">
                    @if(isset($violationRecord) && $violationRecord->id)
                        <a href="{{ route('violations.edit', $violationRecord->id) }}" class="inline-flex items-center gap-1.5 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 font-medium text-sm py-2 px-4 rounded-lg shadow-sm transition-colors">Edit</a>
                    @endif
                    <a href="{{ route('violations.index') }}" class="inline-flex items-center gap-1.5 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 font-medium text-sm py-2 px-4 rounded-lg shadow-sm transition-colors">Back</a>
                </div>
            </div>
            <div class="px-6 py-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <div>
                            <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Student</p>
                            <p class="mt-1 text-sm text-slate-900">{{ optional($violationRecord->student)->student_no ?? 'N/A' }} - {{ optional($violationRecord->student)->last_name ?? 'N/A' }}, {{ optional($violationRecord->student)->first_name ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Program / Section</p>
                            <p class="mt-1 text-sm text-slate-900">{{ optional($violationRecord->student)->program ?? 'N/A' }} - Section {{ optional($violationRecord->student)->section ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Date Reported</p>
                            <p class="mt-1 text-sm text-slate-900">{{ optional($violationRecord->date_reported)->format('F d, Y') ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Date of Incident</p>
                            <p class="mt-1 text-sm text-slate-900">{{ optional($violationRecord->date_of_incident)->format('F d, Y') ?? 'N/A' }}</p>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div>
                            <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Reporting Personnel</p>
                            <p class="mt-1 text-sm text-slate-900">{{ $violationRecord->reporting_personnel }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Office</p>
                            <p class="mt-1 text-sm text-slate-900">{{ $violationRecord->office }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Violation Category / Type</p>
                            <p class="mt-1 text-sm text-slate-900">{{ $violationRecord->violation_category }} - {{ $violationRecord->violation_type }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Decision</p>
                            <p class="mt-1 text-sm text-slate-900">{{ $violationRecord->decision ?? 'Pending' }}</p>
                        </div>
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-slate-50 rounded-lg p-4">
                        <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Specific Violation</p>
                        <p class="mt-1 text-sm text-slate-900">{{ $violationRecord->specific_violation }}</p>
                    </div>
                    <div class="bg-slate-50 rounded-lg p-4">
                        <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Current Offense Number</p>
                        <p class="mt-1 text-sm font-bold text-primary-700">{{ $violationRecord->current_offense_number }}</p>
                    </div>
                    <div class="bg-rose-50 rounded-lg p-4 md:col-span-2">
                        <p class="text-xs font-medium text-rose-600 uppercase tracking-wider">Assigned Sanction</p>
                        <p class="mt-1 text-sm font-semibold text-rose-900">{{ $violationRecord->assigned_sanction }}</p>
                    </div>
                    <div class="bg-slate-50 rounded-lg p-4">
                        <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Incident Details</p>
                        <p class="mt-1 text-sm text-slate-900 whitespace-pre-line">{{ $violationRecord->incident_details }}</p>
                    </div>
                    <div class="bg-slate-50 rounded-lg p-4">
                        <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Additional Information</p>
                        <div class="mt-1 text-sm text-slate-900 space-y-1">
                            <p>Evidence Attached: <span class="font-medium">{{ $violationRecord->evidence_attached ? 'Yes' : 'No' }}</span></p>
                            <p>Witness: <span class="font-medium">{{ $violationRecord->witness ?? 'N/A' }}</span></p>
                            <p>Hearing Schedule: <span class="font-medium">{{ optional($violationRecord->hearing_schedule)->format('F d, Y') ?? 'N/A' }}</span></p>
                            <p>Status: <span class="font-medium">{{ $violationRecord->status }}</span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
