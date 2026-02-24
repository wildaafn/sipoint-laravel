<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ViolationCategoryTemplateExport implements FromCollection, WithHeadings
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return collect([
            [
                'nama_pelanggaran' => 'Terlambat masuk sekolah',
                'tipe' => 'ringan',
                'poin' => 5,
            ],
            [
                'nama_pelanggaran' => 'Berkelahi di lingkungan sekolah',
                'tipe' => 'berat',
                'poin' => 50,
            ],
            [
                'nama_pelanggaran' => 'Tidak mengerjakan tugas',
                'tipe' => 'sedang',
                'poin' => 15,
            ],
        ]);
    }

    public function headings(): array
    {
        return [
            'nama_pelanggaran',
            'tipe',
            'poin',
        ];
    }
}
