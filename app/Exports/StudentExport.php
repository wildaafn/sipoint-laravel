<?php

namespace App\Exports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class StudentExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Student::with('classroom')->orderBy('name')->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'NIS',
            'Nama Lengkap',
            'Kelas',
            'Status',
            'Total Poin',
        ];
    }

    public function map($student): array
    {
        return [
            $student->id,
            $student->nis,
            $student->name,
            $student->classroom ? $student->classroom->name : '-',
            $student->status,
            $student->total_points,
        ];
    }
}
