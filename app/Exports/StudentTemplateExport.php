<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class StudentTemplateExport implements FromCollection, WithHeadings
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return collect([
            [
                'nis' => '12345',
                'nama_lengkap' => 'John Doe',
                'kelas' => 'X RPL 1',
                'status' => 'aktif',
            ],
            [
                'nis' => '67890',
                'nama_lengkap' => 'Jane Doe',
                'kelas' => 'XI TKJ 2',
                'status' => 'aktif',
            ],
        ]);
    }

    public function headings(): array
    {
        return [
            'nis',
            'nama_lengkap',
            'kelas',
            'status',
        ];
    }
}
