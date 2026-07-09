<?php

namespace App\Imports;

use App\Models\Student;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class StudentImport implements ToCollection, WithHeadingRow
{
    public $skipped = [];

    public $imported = 0;

    public function collection(Collection $rows): void
    {
        foreach ($rows as $row) {
            $studentNo = trim($row['student_no'] ?? '');

            if ($studentNo === '') {
                continue;
            }

            $exists = Student::where('student_no', $studentNo)->exists();

            if ($exists) {
                $this->skipped[] = $studentNo;

                continue;
            }

            Student::create([
                'student_no' => $studentNo,
                'last_name' => trim($row['last_name'] ?? ''),
                'first_name' => trim($row['first_name'] ?? ''),
                'middle_name' => trim($row['middle_name'] ?? '') ?: null,
                'program' => trim($row['program'] ?? ''),
                'year_level' => trim($row['year_level'] ?? ''),
                'section' => trim($row['section'] ?? ''),
                'contact_number' => trim($row['contact_number'] ?? '') ?: null,
                'adviser' => trim($row['adviser'] ?? '') ?: null,
            ]);

            $this->imported++;
        }
    }
}
