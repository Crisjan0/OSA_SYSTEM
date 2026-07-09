@props([
    'name' => 'student_id',
    'selected' => null,
    'required' => false,
    'students' => [],
])

@php
    $selectedStudent = null;
    if ($selected) {
        $selectedStudent = collect($students)->firstWhere('id', $selected);
    }
@endphp

<div
    x-data="{
        open: false,
        query: '{{ $selectedStudent ? $selectedStudent->student_no . ' - ' . $selectedStudent->last_name . ', ' . $selectedStudent->first_name : '' }}',
        selectedId: {{ $selected ?: 'null' }},
        students: {{ Js::from($students) }},

        get filtered() {
            if (!this.query.trim()) return this.students;
            const q = this.query.toLowerCase();
            return this.students.filter(s =>
                s.student_no.toLowerCase().includes(q) ||
                s.last_name.toLowerCase().includes(q) ||
                s.first_name.toLowerCase().includes(q)
            );
        },

        select(student) {
            this.selectedId = student.id;
            this.query = student.student_no + ' - ' + student.last_name + ', ' + student.first_name;
            this.open = false;
            this.$refs.hidden.value = student.id;
            this.$refs.hidden.dispatchEvent(new Event('input', { bubbles: true }));
            this.$refs.hidden.dispatchEvent(new Event('change', { bubbles: true }));
        },

        clear() {
            this.selectedId = null;
            this.query = '';
            this.open = false;
            this.$refs.hidden.value = '';
            this.$refs.hidden.dispatchEvent(new Event('input', { bubbles: true }));
            this.$refs.hidden.dispatchEvent(new Event('change', { bubbles: true }));
        },

        init() {
            if (this.selectedId) {
                this.$refs.hidden.value = this.selectedId;
            }
        }
    }"
    class="relative"
>
    <input type="hidden" name="{{ $name }}" x-ref="hidden" value="{{ $selected }}" {{ $required ? 'required' : '' }}>

    <div class="relative">
        <input
            type="text"
            x-model="query"
            @focus="open = true"
            @input="open = true"
            @click.away="open = false"
            @keydown.escape="open = false"
            @keydown.down.prevent="$focus.wrap().next()"
            @keydown.up.prevent="$focus.wrap().previous()"
            autocomplete="off"
            placeholder="Search student name or ID..."
            class="w-full rounded-lg border-slate-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm"
        >
        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </div>
    </div>

    <div
        x-show="open && filtered.length > 0"
        @click.away="open = false"
        x-cloak
        class="absolute z-50 mt-1 w-full bg-white border border-slate-200 rounded-lg shadow-lg max-h-60 overflow-y-auto"
    >
        <template x-for="(student, index) in filtered" :key="student.id">
            <button
                type="button"
                @click="select(student)"
                @keydown.enter="select(student)"
                class="w-full text-left px-4 py-2.5 text-sm hover:bg-primary-50 hover:text-primary-700 focus:bg-primary-50 focus:text-primary-700 focus:outline-none border-b border-slate-100 last:border-b-0 transition-colors"
                :class="{ 'bg-primary-50 text-primary-700': student.id === selectedId }"
            >
                <span class="font-medium" x-text="student.last_name + ', ' + student.first_name"></span>
                <span class="text-slate-400 ml-2" x-text="'(' + student.student_no + ')'"></span>
            </button>
        </template>
    </div>

    <div
        x-show="open && query.trim() !== '' && filtered.length === 0"
        x-cloak
        class="absolute z-50 mt-1 w-full bg-white border border-slate-200 rounded-lg shadow-lg p-4 text-sm text-slate-500 text-center"
    >
        No students found matching "<span x-text="query"></span>"
    </div>

    <button
        type="button"
        x-show="selectedId"
        @click="clear()"
        x-cloak
        class="mt-1.5 text-xs text-slate-500 hover:text-red-600 transition-colors"
    >
        &times; Clear selection
    </button>
</div>
