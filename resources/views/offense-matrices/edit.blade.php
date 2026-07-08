<x-app-layout>
    <x-slot name="page-title">Edit Offense Matrix Entry</x-slot>
    <div class="space-y-6">
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
            <div class="px-6 py-5 border-b border-slate-200">
                <h2 class="text-lg font-semibold text-slate-900">Edit Entry</h2>
                <p class="text-sm text-slate-500 mt-0.5">Update this sanction configuration.</p>
            </div>
            <form action="{{ route('offense-matrices.update', $offenseMatrix->id) }}" method="POST" class="p-6 space-y-6">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Category *</label>
                        <select name="category" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" required>
                            <option value="Academic" {{ $offenseMatrix->category == 'Academic' ? 'selected' : '' }}>Academic</option>
                            <option value="College" {{ $offenseMatrix->category == 'College' ? 'selected' : '' }}>College</option>
                        </select>
                        @error('category') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Type *</label>
                        <select name="type" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" required>
                            <option value="Minor" {{ $offenseMatrix->type == 'Minor' ? 'selected' : '' }}>Minor</option>
                            <option value="Major" {{ $offenseMatrix->type == 'Major' ? 'selected' : '' }}>Major</option>
                        </select>
                        @error('type') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Offense Number *</label>
                        <select name="offense_number" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" required>
                            <option value="1st" {{ $offenseMatrix->offense_number == '1st' ? 'selected' : '' }}>1st</option>
                            <option value="2nd" {{ $offenseMatrix->offense_number == '2nd' ? 'selected' : '' }}>2nd</option>
                            <option value="3rd" {{ $offenseMatrix->offense_number == '3rd' ? 'selected' : '' }}>3rd</option>
                            <option value="4th" {{ $offenseMatrix->offense_number == '4th' ? 'selected' : '' }}>4th</option>
                            <option value="5th" {{ $offenseMatrix->offense_number == '5th' ? 'selected' : '' }}>5th</option>
                            <option value="5th+" {{ $offenseMatrix->offense_number == '5th+' ? 'selected' : '' }}>5th+</option>
                        </select>
                        @error('offense_number') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Sanction *</label>
                        <input type="text" name="sanction" value="{{ old('sanction', $offenseMatrix->sanction) }}" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" required>
                        @error('sanction') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200">
                    <a href="{{ route('offense-matrices.index') }}" class="text-slate-600 hover:text-slate-900 text-sm font-medium">Cancel</a>
                    <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white font-medium py-2 px-5 rounded-lg shadow-sm transition-colors text-sm">Update Entry</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
