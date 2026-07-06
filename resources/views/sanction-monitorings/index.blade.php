<x-app-layout>
    <x-slot name="page-title">Sanction Monitoring</x-slot>
    <div class="space-y-6">
        <p class="text-sm text-slate-500">Track and monitor active sanctions across students.</p>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-4">
            <form method="GET" action="{{ route('sanction-monitorings.index') }}" class="flex items-center gap-3">
                <div class="relative flex-1 max-w-md">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/></svg>
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search student name, violation, sanction, status..." class="w-full rounded-lg border-slate-300 pl-9 pr-4 py-2 text-sm shadow-sm focus:border-primary-500 focus:ring-primary-500">
                </div>
                <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white font-medium py-2 px-5 rounded-lg shadow-sm transition-colors text-sm">Search</button>
                @if(!empty($search))
                    <a href="{{ route('sanction-monitorings.index') }}" class="text-slate-600 hover:text-slate-900 text-sm font-medium">Clear</a>
                @endif
            </form>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Student</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Violation</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Offense</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Sanction</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Start Date</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">End Date</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($monitorings as $item)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4 font-medium text-slate-900">{{ $item->student->last_name }}, {{ $item->student->first_name }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $item->violation }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $item->offense_number }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $item->sanction }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ \Carbon\Carbon::parse($item->start_date)->format('Y-m-d') }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $item->end_date ? \Carbon\Carbon::parse($item->end_date)->format('Y-m-d') : 'N/A' }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @if($item->completion_status == 'Pending') bg-amber-100 text-amber-800 @else bg-emerald-100 text-emerald-800 @endif
                                    ">{{ $item->completion_status }}</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    @if($item->completion_status !== 'Completed')
                                        <form action="{{ route('sanction-monitorings.complete', $item->id) }}" method="POST" onsubmit="return confirm('Mark this sanction as completed?');" class="inline">
                                            @csrf
                                            <button type="submit" class="text-emerald-600 hover:text-emerald-800 font-medium text-xs">Complete</button>
                                        </form>
                                    @else
                                        <span class="text-slate-400 text-xs">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="px-6 py-12 text-center text-slate-500">No sanction records found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($monitorings->hasPages())
                <div class="px-6 py-4 border-t border-slate-200 bg-slate-50">{{ $monitorings->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
