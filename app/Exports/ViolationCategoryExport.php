<?php

namespace App\Exports;

use App\Models\ViolationCategory;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ViolationCategoryExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return ViolationCategory::orderBy('type')->orderBy('name')->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama Pelanggaran',
            'Tipe',
            'Poin',
        ];
    }

    public function map($category): array
    {
        return [
            $category->id,
            $category->name,
            $category->type ?? '-',
            $category->points,
        ];
    }
}
