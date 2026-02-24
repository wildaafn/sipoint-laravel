<?php

namespace App\Exports;

use App\Models\Classroom;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ClassroomExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Classroom::with('teacher')->orderBy('name')->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama Kelas',
            'Jurusan',
            'Tingkat',
            'Wali Kelas',
        ];
    }

    public function map($classroom): array
    {
        return [
            $classroom->id,
            $classroom->name,
            $classroom->major ?? '-',
            $classroom->level ?? '-',
            $classroom->teacher ? $classroom->teacher->name : '-',
        ];
    }
}
