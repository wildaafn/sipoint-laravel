<?php

namespace App\Imports;

use App\Models\Classroom;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class ClassroomsImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // Skip if name is already exists
        if (Classroom::where('name', $row['nama_kelas'])->exists()) {
            return null;
        }

        return new Classroom([
            'name' => $row['nama_kelas'],
            'major' => $row['jurusan'] ?? null,
            'level' => $row['tingkat'] ?? null,
        ]);
    }

    public function rules(): array
    {
        return [
            'nama_kelas' => 'required|string',
            'jurusan' => 'nullable|string',
            'tingkat' => 'nullable|string',
        ];
    }
}
