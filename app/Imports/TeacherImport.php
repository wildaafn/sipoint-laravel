<?php

namespace App\Imports;

use App\Models\Teacher;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class TeacherImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new Teacher([
            'nip' => $row['nip'] ?? null,
            'name' => $row['nama_lengkap'],
            'email' => $row['email'] ?? null,
            'phone' => $row['no_telepon'] ?? null,
        ]);
    }

    public function rules(): array
    {
        return [
            'nama_lengkap' => 'required|string',
            'nip' => 'nullable|unique:teachers,nip',
            'email' => 'nullable|email|unique:teachers,email',
            'no_telepon' => 'nullable|string',
        ];
    }

    public function customValidationMessages()
    {
        return [
            'nip.unique' => 'NIP :input sudah terdaftar.',
            'email.unique' => 'Email :input sudah terdaftar.',
        ];
    }
}
