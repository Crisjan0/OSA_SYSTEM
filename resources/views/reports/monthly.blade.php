<x-app-layout>
    <x-slot name="page-title">Monthly Discipline Report</x-slot>
    <div class="space-y-6">
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <form method="GET" action="{{ route('reports.monthly') }}" class="flex items-center gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Year</label>
                    <input type="number" name="year" value="{{ $year }}" class="rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm" min="2000" max="2100">
                </div>
                <div class="pt-5">
                    <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white font-medium py-2 px-5 rounded-lg shadow-sm transition-colors text-sm">Generate</button>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-200 bg-slate-50">
                <h2 class="text-base font-semibold text-slate-900">Monthly Discipline Report - {{ $year }}</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Category</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-slate-500 uppercase">1st Offense</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-slate-500 uppercase">2nd Offense</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-slate-500 uppercase">3rd Offense</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-slate-500 uppercase">4th Offense</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-slate-500 uppercase">5th+ Offense</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-slate-500 uppercase">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach($report as $row)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4 font-medium text-slate-900">{{ $row['category'] }}</td>
                                <td class="px-6 py-4 text-center text-slate-600">{{ $row['first'] }}</td>
                                <td class="px-6 py-4 text-center text-slate-600">{{ $row['second'] }}</td>
                                <td class="px-6 py-4 text-center text-slate-600">{{ $row['third'] }}</td>
                                <td class="px-6 py-4 text-center text-slate-600">{{ $row['fourth'] }}</td>
                                <td class="px-6 py-4 text-center text-slate-600">{{ $row['fifthPlus'] }}</td>
                                <td class="px-6 py-4 text-center font-bold text-slate-900">{{ $row['total'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
