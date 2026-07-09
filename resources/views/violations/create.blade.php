<x-app-layout>
    <x-slot name="page-title">New Violation Record</x-slot>
    <div class="max-w-3xl mx-auto">
        {{-- Back Navigation --}}
        <div class="mb-4">
            <a href="{{ route('violations.index') }}" class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-slate-700 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Back to Violations
            </a>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
            {{-- Header --}}
            <div class="px-6 py-5 border-b border-slate-200">
                <div class="flex items-center gap-3">
                    <div class="flex-shrink-0 w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900">Report Violation</h2>
                        <p class="text-sm text-slate-500 mt-0.5">Fill in the incident details below. Sanction will be auto-assigned based on the offense matrix.</p>
                    </div>
                </div>
            </div>

            <form action="{{ route('violations.store') }}" method="POST" class="p-6 space-y-8">
                @csrf

                {{-- Student & Dates Section --}}
                <div>
                    <h3 class="text-sm font-semibold text-slate-900 mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        Student & Date Information
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Student <span class="text-red-500">*</span></label>
                            <x-student-select
                                name="student_id"
                                :students="$students"
                                :selected="old('student_id', $selectedStudentId ?? '')"
                                required
                            />
                            @error('student_id') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Date of Incident <span class="text-red-500">*</span></label>
                            <input type="date" name="date_of_incident" value="{{ old('date_of_incident') }}" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" required>
                            @error('date_of_incident') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Date Reported <span class="text-red-500">*</span></label>
                            <input type="date" name="date_reported" value="{{ old('date_reported') }}" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" required>
                            @error('date_reported') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Reporting Personnel <span class="text-red-500">*</span></label>
                            <input type="text" name="reporting_personnel" value="{{ old('reporting_personnel') }}" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" placeholder="e.g. Prof. Santos" required>
                            @error('reporting_personnel') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Office <span class="text-red-500">*</span></label>
                            <input type="text" name="office" value="{{ old('office') }}" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" placeholder="e.g. Office of Student Affairs" required>
                            @error('office') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                {{-- Divider --}}
                <div class="border-t border-slate-200"></div>

                {{-- Violation Details Section --}}
                <div>
                    <h3 class="text-sm font-semibold text-slate-900 mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        Violation Details
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Violation Category <span class="text-red-500">*</span></label>
                            <select name="violation_category" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" required>
                                <option value="">-- Select --</option>
                                <option value="Academic" {{ old('violation_category') === 'Academic' ? 'selected' : '' }}>Academic</option>
                                <option value="College" {{ old('violation_category') === 'College' ? 'selected' : '' }}>College</option>
                            </select>
                            @error('violation_category') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Violation Type <span class="text-red-500">*</span></label>
                            <select name="violation_type" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" required>
                                <option value="">-- Select --</option>
                                <option value="Minor" {{ old('violation_type') === 'Minor' ? 'selected' : '' }}>Minor</option>
                                <option value="Major" {{ old('violation_type') === 'Major' ? 'selected' : '' }}>Major</option>
                            </select>
                            @error('violation_type') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Specific Violation <span class="text-red-500">*</span></label>
                            <input type="text" name="specific_violation" value="{{ old('specific_violation') }}" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" placeholder="e.g. Cheating during examination" required>
                            @error('specific_violation') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Incident Details <span class="text-red-500">*</span></label>
                            <textarea name="incident_details" rows="4" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" placeholder="Describe what happened..." required>{{ old('incident_details') }}</textarea>
                            @error('incident_details') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                {{-- Divider --}}
                <div class="border-t border-slate-200"></div>

                {{-- Additional Information Section --}}
                <div>
                    <h3 class="text-sm font-semibold text-slate-900 mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Additional Information
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Witness</label>
                            <input type="text" name="witness" value="{{ old('witness') }}" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" placeholder="e.g. Mr. Cruz">
                            @error('witness') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Hearing Schedule</label>
                            <input type="date" name="hearing_schedule" value="{{ old('hearing_schedule') }}" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                            @error('hearing_schedule') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Decision</label>
                            <select name="decision" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                                <option value="">-- Select --</option>
                                <option value="Liable" {{ old('decision') === 'Liable' ? 'selected' : '' }}>Liable</option>
                                <option value="Not Liable" {{ old('decision') === 'Not Liable' ? 'selected' : '' }}>Not Liable</option>
                            </select>
                            @error('decision') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Status <span class="text-red-500">*</span></label>
                            <select name="status" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" required>
                                <option value="New Case" {{ old('status', 'New Case') === 'New Case' ? 'selected' : '' }}>New Case</option>
                                <option value="Pending Investigation" {{ old('status') === 'Pending Investigation' ? 'selected' : '' }}>Pending Investigation</option>
                                <option value="Under Preliminary Review" {{ old('status') === 'Under Preliminary Review' ? 'selected' : '' }}>Under Preliminary Review</option>
                                <option value="Under Conference" {{ old('status') === 'Under Conference' ? 'selected' : '' }}>Under Conference</option>
                                <option value="Under Hearing" {{ old('status') === 'Under Hearing' ? 'selected' : '' }}>Under Hearing</option>
                                <option value="Pending Decision" {{ old('status') === 'Pending Decision' ? 'selected' : '' }}>Pending Decision</option>
                                <option value="Under Appeal" {{ old('status') === 'Under Appeal' ? 'selected' : '' }}>Under Appeal</option>
                                <option value="Sanction Ongoing" {{ old('status') === 'Sanction Ongoing' ? 'selected' : '' }}>Sanction Ongoing</option>
                                <option value="Sanction Completed" {{ old('status') === 'Sanction Completed' ? 'selected' : '' }}>Sanction Completed</option>
                                <option value="Resolved" {{ old('status') === 'Resolved' ? 'selected' : '' }}>Resolved</option>
                                <option value="Closed" {{ old('status') === 'Closed' ? 'selected' : '' }}>Closed</option>
                                <option value="Archived" {{ old('status') === 'Archived' ? 'selected' : '' }}>Archived</option>
                            </select>
                            @error('status') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div class="md:col-span-2">
                            <div class="flex items-center gap-3 p-3 bg-slate-50 rounded-lg border border-slate-200">
                                <input type="checkbox" name="evidence_attached" value="1" id="evidence_attached" class="rounded border-slate-300 text-primary-600 focus:ring-primary-500" {{ old('evidence_attached') ? 'checked' : '' }}>
                                <label for="evidence_attached" class="text-sm text-slate-700 cursor-pointer">Evidence Attached</label>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Note --}}
                <div class="bg-amber-50 border border-amber-200 rounded-lg p-4">
                    <p class="text-sm text-amber-800 flex items-start gap-2">
                        <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span><strong>Note:</strong> The corresponding sanction will be automatically determined based on the student's previous offenses in the same violation category and type.</span>
                    </p>
                </div>

                {{-- Actions --}}
                <div class="flex items-center justify-end gap-3 pt-5 border-t border-slate-200">
                    <a href="{{ route('violations.index') }}" class="px-5 py-2.5 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition-colors">Cancel</a>
                    <button type="submit" class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Save Record
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
