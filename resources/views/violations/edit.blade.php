<x-app-layout>
    <x-slot name="page-title">Edit Violation Record</x-slot>
    <div class="space-y-6">
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
            <div class="px-6 py-5 border-b border-slate-200">
                <h2 class="text-lg font-semibold text-slate-900">Edit Violation Record</h2>
                <p class="text-sm text-slate-500 mt-0.5">Case No. {{ $violation->case_no }} — Update the incident details below.</p>
            </div>
            
            <form action="{{ route('violations.update', $violation->id) }}" method="POST" class="p-6 space-y-6">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Case No.</label>
                        <input type="text" value="{{ $violation->case_no }}" disabled class="w-full rounded-lg border-slate-200 bg-slate-50 text-slate-600 sm:text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Student *</label>
                        <select name="student_id" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" required>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}" {{ $violation->student_id == $student->id ? 'selected' : '' }}>
                                    {{ $student->student_no }} - {{ $student->last_name }}, {{ $student->first_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('student_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Date Reported *</label>
                        <input type="date" name="date_reported" value="{{ old('date_reported', $violation->date_reported) }}" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" required>
                        @error('date_reported') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Date of Incident *</label>
                        <input type="date" name="date_of_incident" value="{{ old('date_of_incident', $violation->date_of_incident) }}" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" required>
                        @error('date_of_incident') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Reporting Personnel *</label>
                        <input type="text" name="reporting_personnel" value="{{ old('reporting_personnel', $violation->reporting_personnel) }}" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" required>
                        @error('reporting_personnel') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Office *</label>
                        <input type="text" name="office" value="{{ old('office', $violation->office) }}" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" required>
                        @error('office') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Violation Category *</label>
                        <select name="violation_category" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" required>
                            <option value="Academic" {{ $violation->violation_category == 'Academic' ? 'selected' : '' }}>Academic</option>
                            <option value="College" {{ $violation->violation_category == 'College' ? 'selected' : '' }}>College</option>
                        </select>
                        @error('violation_category') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Violation Type *</label>
                        <select name="violation_type" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" required>
                            <option value="Minor" {{ $violation->violation_type == 'Minor' ? 'selected' : '' }}>Minor</option>
                            <option value="Major" {{ $violation->violation_type == 'Major' ? 'selected' : '' }}>Major</option>
                        </select>
                        @error('violation_type') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="md:col-span-2 lg:col-span-3">
                        <label class="block text-sm font-medium text-slate-700 mb-1">Specific Violation *</label>
                        <input type="text" name="specific_violation" value="{{ old('specific_violation', $violation->specific_violation) }}" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" required>
                        @error('specific_violation') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="md:col-span-2 lg:col-span-3">
                        <label class="block text-sm font-medium text-slate-700 mb-1">Incident Details *</label>
                        <textarea name="incident_details" rows="4" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" required>{{ old('incident_details', $violation->incident_details) }}</textarea>
                        @error('incident_details') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" name="evidence_attached" value="1" class="rounded border-slate-300 text-primary-600 focus:ring-primary-500" {{ old('evidence_attached', $violation->evidence_attached) ? 'checked' : '' }}>
                        <span class="ml-2 text-sm text-slate-700">Evidence Attached</span>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Witness</label>
                        <input type="text" name="witness" value="{{ old('witness', $violation->witness) }}" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                        @error('witness') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Hearing Schedule</label>
                        <input type="date" name="hearing_schedule" value="{{ old('hearing_schedule', $violation->hearing_schedule) }}" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                        @error('hearing_schedule') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Decision</label>
                        <select name="decision" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                            <option value="">-- Select --</option>
                            <option value="Liable" {{ $violation->decision == 'Liable' ? 'selected' : '' }}>Liable</option>
                            <option value="Not Liable" {{ $violation->decision == 'Not Liable' ? 'selected' : '' }}>Not Liable</option>
                        </select>
                        @error('decision') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Status *</label>
                        <select name="status" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" required>
                            <option value="New Case" {{ $violation->status == 'New Case' ? 'selected' : '' }}>New Case</option>
                            <option value="Pending Investigation" {{ $violation->status == 'Pending Investigation' ? 'selected' : '' }}>Pending Investigation</option>
                            <option value="Under Preliminary Review" {{ $violation->status == 'Under Preliminary Review' ? 'selected' : '' }}>Under Preliminary Review</option>
                            <option value="Under Conference" {{ $violation->status == 'Under Conference' ? 'selected' : '' }}>Under Conference</option>
                            <option value="Under Hearing" {{ $violation->status == 'Under Hearing' ? 'selected' : '' }}>Under Hearing</option>
                            <option value="Pending Decision" {{ $violation->status == 'Pending Decision' ? 'selected' : '' }}>Pending Decision</option>
                            <option value="Under Appeal" {{ $violation->status == 'Under Appeal' ? 'selected' : '' }}>Under Appeal</option>
                            <option value="Sanction Ongoing" {{ $violation->status == 'Sanction Ongoing' ? 'selected' : '' }}>Sanction Ongoing</option>
                            <option value="Sanction Completed" {{ $violation->status == 'Sanction Completed' ? 'selected' : '' }}>Sanction Completed</option>
                            <option value="Resolved" {{ $violation->status == 'Resolved' ? 'selected' : '' }}>Resolved</option>
                            <option value="Closed" {{ $violation->status == 'Closed' ? 'selected' : '' }}>Closed</option>
                            <option value="Archived" {{ $violation->status == 'Archived' ? 'selected' : '' }}>Archived</option>
                        </select>
                        @error('status') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200">
                    <a href="{{ route('violations.index') }}" class="text-slate-600 hover:text-slate-900 text-sm font-medium">Cancel</a>
                    <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white font-medium py-2 px-5 rounded-lg shadow-sm transition-colors text-sm">Update Record</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>