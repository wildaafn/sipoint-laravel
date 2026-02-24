<?php

namespace App\Imports;

use App\Models\ViolationCategory;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class ViolationCategoryImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new ViolationCategory([
            'name' => $row['nama_pelanggaran'],
            'type' => $this->mapType($row['tipe'] ?? null),
            'points' => (int) ($row['poin'] ?? 0),
        ]);
    }

    public function rules(): array
    {
        return [
            'nama_pelanggaran' => 'required|string',
            'tipe' => 'nullable|string',
            'poin' => 'required|integer|min:0',
        ];
    }

    public function customValidationMessages()
    {
        return [
            'nama_pelanggaran.required' => 'Nama pelanggaran wajib diisi.',
            'poin.required' => 'Poin wajib diisi.',
            'poin.integer' => 'Poin harus berupa angka.',
            'poin.min' => 'Poin tidak boleh kurang dari 0.',
        ];
    }

    /**
     * Map Indonesian type names to stored values.
     */
    private function mapType(?string $type): ?string
    {
        if ($type === null) {
            return null;
        }

        $map = [
            'ringan' => 'ringan',
            'sedang' => 'sedang',
            'berat' => 'berat',
        ];

        return $map[strtolower(trim($type))] ?? $type;
    }
}
