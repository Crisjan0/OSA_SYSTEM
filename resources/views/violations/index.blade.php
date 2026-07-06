<x-app-layout>
    <x-slot name="page-title">Violation Records</x-slot>
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <p class="text-sm text-slate-500">View and manage all violation records.</p>
            <a href="{{ route('violations.create') }}" class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white font-medium py-2 px-4 rounded-lg shadow-sm transition-colors text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                New Record
            </a>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-4">
            <form method="GET" action="{{ route('violations.index') }}" class="flex items-center gap-3">
                <div class="relative flex-1 max-w-md">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/></svg>
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search case no., violation, status, or student name..." class="w-full rounded-lg border-slate-300 pl-9 pr-4 py-2 text-sm shadow-sm focus:border-primary-500 focus:ring-primary-500">
                </div>
                <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white font-medium py-2 px-5 rounded-lg shadow-sm transition-colors text-sm">Search</button>
                @if(!empty($search))
                    <a href="{{ route('violations.index') }}" class="text-slate-600 hover:text-slate-900 text-sm font-medium">Clear</a>
                @endif
            </form>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Case No.</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Student</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Category</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Offense</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Sanction</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($records as $record)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4 font-mono text-xs text-slate-600">{{ $record->case_no }}</td>
                                <td class="px-6 py-4 font-medium text-slate-900">{{ optional($record->student)->last_name ?? 'N/A' }}, {{ optional($record->student)->first_name ?? 'N/A' }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ optional($record->date_reported)->format('Y-m-d') ?? 'N/A' }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $record->violation_category }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $record->violation_type }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @switch($record->current_offense_number)
                                            @case('1st') bg-blue-100 text-blue-800 @break
                                            @case('2nd') bg-amber-100 text-amber-800 @break
                                            @case('3rd') bg-orange-100 text-orange-800 @break
                                            @case('4th') bg-red-100 text-red-800 @break
                                            @default bg-rose-100 text-rose-800 @break
                                        @endswitch
                                    ">{{ $record->current_offense_number }}</span>
                                </td>
                                <td class="px-6 py-4 text-slate-600">{{ $record->assigned_sanction }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @switch($record->status)
                                            @case('New Case') bg-gray-100 text-gray-800 @break
                                            @case('Pending Investigation') bg-yellow-100 text-yellow-800 @break
                                            @case('Under Conference') bg-blue-100 text-blue-800 @break
                                            @case('Under Hearing') bg-purple-100 text-purple-800 @break
                                            @case('Under Appeal') bg-orange-100 text-orange-800 @break
                                            @case('Resolved') bg-green-100 text-green-800 @break
                                            @case('Closed') bg-gray-100 text-gray-800 @break
                                            @case('Sanction Completed') bg-teal-100 text-teal-800 @break
                                            @case('Archived') bg-gray-100 text-gray-800 @break
                                            @default bg-gray-100 text-gray-800 @break
                                        @endswitch
                                    ">{{ $record->status }}</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-3">
                                        <a href="{{ route('violations.show', $record->id) }}" class="text-primary-600 hover:text-primary-800 font-medium text-xs">View</a>
                                        <a href="{{ route('violations.edit', $record->id) }}" class="text-indigo-600 hover:text-indigo-800 font-medium text-xs">Edit</a>
                                        <form action="{{ route('violations.destroy', $record->id) }}" method="POST" onsubmit="return confirm('Delete this record?');" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 font-medium text-xs">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="px-6 py-12 text-center text-slate-500">No violation records found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($records->hasPages())
                <div class="px-6 py-4 border-t border-slate-200 bg-slate-50">{{ $records->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
