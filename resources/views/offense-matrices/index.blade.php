<x-app-layout>
    <x-slot name="page-title">Offense Matrix</x-slot>
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <p class="text-sm text-slate-500">Manage sanction configurations per violation category and offense level.</p>
            <a href="{{ route('offense-matrices.create') }}" class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white font-medium py-2 px-4 rounded-lg shadow-sm transition-colors text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add Entry
            </a>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-4">
            <form method="GET" action="{{ route('offense-matrices.index') }}" class="flex items-center gap-3">
                <div class="relative flex-1 max-w-md">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/></svg>
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search category, type, offense, or sanction..." class="w-full rounded-lg border-slate-300 pl-9 pr-4 py-2 text-sm shadow-sm focus:border-primary-500 focus:ring-primary-500">
                </div>
                <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white font-medium py-2 px-5 rounded-lg shadow-sm transition-colors text-sm">Search</button>
                @if(!empty($search))
                    <a href="{{ route('offense-matrices.index') }}" class="text-slate-600 hover:text-slate-900 text-sm font-medium">Clear</a>
                @endif
            </form>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Category</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Offense</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Sanction</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($matrices as $matrix)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @if($matrix->category == 'Academic') bg-blue-100 text-blue-800 @else bg-purple-100 text-purple-800 @endif
                                    ">{{ $matrix->category }}</span>
                                </td>
                                <td class="px-6 py-4 text-slate-600">{{ $matrix->type }}</td>
                                <td class="px-6 py-4 font-medium text-slate-900">{{ $matrix->offense_number }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $matrix->sanction }}</td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-3">
                                        <a href="{{ route('offense-matrices.edit', $matrix->id) }}" class="text-indigo-600 hover:text-indigo-800 font-medium text-xs">Edit</a>
                                        <form action="{{ route('offense-matrices.destroy', $matrix->id) }}" method="POST" onsubmit="return confirm('Delete this entry?');" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 font-medium text-xs">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-12 text-center text-slate-500">No matrix entries found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($matrices->hasPages())
                <div class="px-6 py-4 border-t border-slate-200 bg-slate-50">{{ $matrices->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
