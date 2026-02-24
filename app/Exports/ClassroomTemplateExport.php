<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ClassroomTemplateExport implements FromCollection, WithHeadings
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return collect([
            [
                'nama_kelas' => 'X DPIB 1',
                'jurusan' => 'DPIB',
                'tingkat' => 'X',
            ],
            [
                'nama_kelas' => 'XI TITL 2',
                'jurusan' => 'TITL',
                'tingkat' => 'XI',
            ],
            [
                'nama_kelas' => 'XII TKJ 1',
                'jurusan' => 'TKJ',
                'tingkat' => 'XII',
            ],
        ]);
    }

    public function headings(): array
    {
        return [
            'nama_kelas',
            'jurusan',
            'tingkat',
        ];
    }
}
