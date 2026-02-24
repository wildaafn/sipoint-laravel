<?php

namespace App\Exports;

use App\Models\Teacher;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TeacherExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Teacher::orderBy('name')->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'NIP',
            'Nama Lengkap',
            'Email',
            'No. Telepon',
        ];
    }

    public function map($teacher): array
    {
        return [
            $teacher->id,
            $teacher->nip ?? '-',
            $teacher->name,
            $teacher->email ?? '-',
            $teacher->phone ?? '-',
        ];
    }
}
