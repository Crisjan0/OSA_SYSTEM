<x-app-layout>
    <x-slot name="page-title">New Violation Record</x-slot>
    <div class="max-w-3xl">
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
            <div class="px-6 py-5 border-b border-slate-200">
                <h2 class="text-lg font-semibold text-slate-900">Report Violation</h2>
                <p class="text-sm text-slate-500 mt-0.5">Fill in the incident details below. Sanction will be auto-assigned based on the offense matrix.</p>
            </div>
            <form action="{{ route('violations.store') }}" method="POST" class="p-6 space-y-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Student *</label>
                        <select name="student_id" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" required>
                            <option value="">-- Select Student --</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}">{{ $student->student_no }} - {{ $student->last_name }}, {{ $student->first_name }}</option>
                            @endforeach
                        </select>
                        @error('student_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Date Reported *</label>
                        <input type="date" name="date_reported" value="{{ old('date_reported') }}" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" required>
                        @error('date_reported') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Date of Incident *</label>
                        <input type="date" name="date_of_incident" value="{{ old('date_of_incident') }}" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" required>
                        @error('date_of_incident') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Reporting Personnel *</label>
                        <input type="text" name="reporting_personnel" value="{{ old('reporting_personnel') }}" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" required>
                        @error('reporting_personnel') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Office *</label>
                        <input type="text" name="office" value="{{ old('office') }}" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" required>
                        @error('office') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Violation Category *</label>
                        <select name="violation_category" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" required>
                            <option value="">-- Select --</option>
                            <option value="Academic">Academic</option>
                            <option value="College">College</option>
                        </select>
                        @error('violation_category') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Violation Type *</label>
                        <select name="violation_type" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" required>
                            <option value="">-- Select --</option>
                            <option value="Minor">Minor</option>
                            <option value="Major">Major</option>
                        </select>
                        @error('violation_type') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 mb-1">Specific Violation *</label>
                        <input type="text" name="specific_violation" value="{{ old('specific_violation') }}" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" required>
                        @error('specific_violation') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 mb-1">Incident Details *</label>
                        <textarea name="incident_details" rows="4" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" required>{{ old('incident_details') }}</textarea>
                        @error('incident_details') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" name="evidence_attached" value="1" class="rounded border-slate-300 text-primary-600 focus:ring-primary-500" {{ old('evidence_attached') ? 'checked' : '' }}>
                        <span class="ml-2 text-sm text-slate-700">Evidence Attached</span>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Witness</label>
                        <input type="text" name="witness" value="{{ old('witness') }}" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                        @error('witness') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Hearing Schedule</label>
                        <input type="date" name="hearing_schedule" value="{{ old('hearing_schedule') }}" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                        @error('hearing_schedule') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Decision</label>
                        <select name="decision" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                            <option value="">-- Select --</option>
                            <option value="Liable">Liable</option>
                            <option value="Not Liable">Not Liable</option>
                        </select>
                        @error('decision') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Status *</label>
                        <select name="status" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" required>
                            <option value="New Case">New Case</option>
                            <option value="Pending Investigation">Pending Investigation</option>
                            <option value="Under Preliminary Review">Under Preliminary Review</option>
                            <option value="Under Conference">Under Conference</option>
                            <option value="Under Hearing">Under Hearing</option>
                            <option value="Pending Decision">Pending Decision</option>
                            <option value="Under Appeal">Under Appeal</option>
                            <option value="Sanction Ongoing">Sanction Ongoing</option>
                            <option value="Sanction Completed">Sanction Completed</option>
                            <option value="Resolved">Resolved</option>
                            <option value="Closed">Closed</option>
                            <option value="Archived">Archived</option>
                        </select>
                        @error('status') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="bg-amber-50 border border-amber-200 rounded-lg p-4">
                    <p class="text-sm text-amber-800 flex items-start gap-2">
                        <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span><strong>Note:</strong> The corresponding sanction will be automatically determined based on the student's previous offenses in the same violation category and type.</span>
                    </p>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200">
                    <a href="{{ route('violations.index') }}" class="text-slate-600 hover:text-slate-900 text-sm font-medium">Cancel</a>
                    <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white font-medium py-2 px-5 rounded-lg shadow-sm transition-colors text-sm">Save Record</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
