<x-app-layout>
    <x-slot name="page-title">Import Students</x-slot>
    <div class="max-w-2xl mx-auto">
        {{-- Back Navigation --}}
        <div class="mb-4">
            <a href="{{ route('students.index') }}" class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-slate-700 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Back to Students
            </a>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
            {{-- Header --}}
            <div class="px-6 py-5 border-b border-slate-200">
                <div class="flex items-center gap-3">
                    <div class="flex-shrink-0 w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900">Import Students</h2>
                        <p class="text-sm text-slate-500 mt-0.5">Upload a CSV or Excel file to bulk import students.</p>
                    </div>
                </div>
            </div>

            <div class="p-6 space-y-6">
                {{-- Instructions --}}
                <div class="bg-slate-50 border border-slate-200 rounded-lg p-4">
                    <h3 class="text-sm font-semibold text-slate-900 mb-2 flex items-center gap-2">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Instructions
                    </h3>
                    <ol class="text-sm text-slate-600 space-y-1 list-decimal list-inside">
                        <li>Download the template file below</li>
                        <li>Fill in the student data (required fields: Student No., Last Name, First Name, Program, Year Level, Section)</li>
                        <li>Save the file as CSV or Excel (.xlsx)</li>
                        <li>Upload the file using the form below</li>
                    </ol>
                </div>

                {{-- Download Template --}}
                <div class="flex items-center justify-center">
                    <a href="{{ route('students.template') }}" download class="inline-flex items-center gap-2 text-sm font-medium text-primary-600 hover:text-primary-700 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        Download Template File
                    </a>
                </div>

                {{-- Upload Form --}}
                <form action="{{ route('students.import.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Select File <span class="text-red-500">*</span></label>
                        <input type="file" name="file" accept=".csv,.xlsx,.xls" class="w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100 file:cursor-pointer file:transition-colors" required>
                        @error('file') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    {{-- Validation Errors --}}
                    @if($errors->any() && !$errors->has('file'))
                        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                            <h4 class="text-sm font-medium text-red-800 mb-2">Import Errors:</h4>
                            <ul class="text-xs text-red-600 space-y-1 list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Actions --}}
                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200">
                        <a href="{{ route('students.index') }}" class="px-5 py-2.5 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 transition-colors">Cancel</a>
                        <button type="submit" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-medium py-2.5 px-5 rounded-lg shadow-sm transition-colors text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                            Import Students
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
