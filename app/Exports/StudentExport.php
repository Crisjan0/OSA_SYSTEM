<?php

namespace App\Exports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StudentExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return Student::orderBy('last_name')
            ->orderBy('first_name')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Student No.',
            'Last Name',
            'First Name',
            'Middle Name',
            'Program',
            'Year Level',
            'Section',
            'Contact Number',
            'Adviser',
        ];
    }

    public function map($student): array
    {
        return [
            $student->student_no,
            $student->last_name,
            $student->first_name,
            $student->middle_name,
            $student->program,
            $student->year_level,
            $student->section,
            $student->contact_number,
            $student->adviser,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
