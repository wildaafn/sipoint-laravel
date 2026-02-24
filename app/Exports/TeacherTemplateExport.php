<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class TeacherTemplateExport implements FromCollection, WithHeadings
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return collect([
            [
                'nip' => '198501012010011001',
                'nama_lengkap' => 'Ahmad Suryadi',
                'email' => 'ahmad@sekolah.sch.id',
                'no_telepon' => '081234567890',
            ],
            [
                'nip' => '199002152015022001',
                'nama_lengkap' => 'Siti Rahayu',
                'email' => 'siti@sekolah.sch.id',
                'no_telepon' => '081298765432',
            ],
        ]);
    }

    public function headings(): array
    {
        return [
            'nip',
            'nama_lengkap',
            'email',
            'no_telepon',
        ];
    }
}
