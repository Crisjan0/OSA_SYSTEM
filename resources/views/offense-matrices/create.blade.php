<x-app-layout>
    <x-slot name="page-title">Add Offense Matrix Entry</x-slot>
    <div class="max-w-2xl mx-auto">
        {{-- Back Navigation --}}
        <div class="mb-4">
            <a href="{{ route('offense-matrices.index') }}" class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-slate-700 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Back to Offense Matrix
            </a>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
            {{-- Header --}}
            <div class="px-6 py-5 border-b border-slate-200">
                <div class="flex items-center gap-3">
                    <div class="flex-shrink-0 w-10 h-10 bg-violet-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900">New Entry</h2>
                        <p class="text-sm text-slate-500 mt-0.5">Add a new sanction configuration to the offense matrix.</p>
                    </div>
                </div>
            </div>

            <form action="{{ route('offense-matrices.store') }}" method="POST" class="p-6 space-y-8">
                @csrf

                {{-- Classification Section --}}
                <div>
                    <h3 class="text-sm font-semibold text-slate-900 mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                        Classification
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Category <span class="text-red-500">*</span></label>
                            <select name="category" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" required>
                                <option value="">-- Select --</option>
                                <option value="Academic" {{ old('category') === 'Academic' ? 'selected' : '' }}>Academic</option>
                                <option value="College" {{ old('category') === 'College' ? 'selected' : '' }}>College</option>
                            </select>
                            @error('category') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Type <span class="text-red-500">*</span></label>
                            <select name="type" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" required>
                                <option value="">-- Select --</option>
                                <option value="Minor" {{ old('type') === 'Minor' ? 'selected' : '' }}>Minor</option>
                                <option value="Major" {{ old('type') === 'Major' ? 'selected' : '' }}>Major</option>
                            </select>
                            @error('type') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                {{-- Divider --}}
                <div class="border-t border-slate-200"></div>

                {{-- Offense & Sanction Section --}}
                <div>
                    <h3 class="text-sm font-semibold text-slate-900 mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        Offense & Sanction
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Offense Number <span class="text-red-500">*</span></label>
                            <select name="offense_number" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" required>
                                <option value="">-- Select --</option>
                                <option value="1st" {{ old('offense_number') === '1st' ? 'selected' : '' }}>1st Offense</option>
                                <option value="2nd" {{ old('offense_number') === '2nd' ? 'selected' : '' }}>2nd Offense</option>
                                <option value="3rd" {{ old('offense_number') === '3rd' ? 'selected' : '' }}>3rd Offense</option>
                                <option value="4th" {{ old('offense_number') === '4th' ? 'selected' : '' }}>4th Offense</option>
                                <option value="5th" {{ old('offense_number') === '5th' ? 'selected' : '' }}>5th Offense</option>
                                <option value="5th+" {{ old('offense_number') === '5th+' ? 'selected' : '' }}>5th+ Offense</option>
                            </select>
                            @error('offense_number') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Sanction <span class="text-red-500">*</span></label>
                            <input type="text" name="sanction" value="{{ old('sanction') }}" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" placeholder="e.g. Warning, Probation, Suspension" required>
                            @error('sanction') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex items-center justify-end gap-3 pt-5 border-t border-slate-200">
                    <a href="{{ route('offense-matrices.index') }}" class="px-5 py-2.5 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition-colors">Cancel</a>
                    <button type="submit" class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Save Entry
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
