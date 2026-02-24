<?php

namespace App\Imports;

use App\Models\Student;
use App\Models\Classroom;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Validation\Rule;

class StudentImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // Find classroom by name
        $classroom = Classroom::where('name', $row['kelas'])->first();

        // If classroom doesn't exist, we might want to skip or create it.
        // For strict data integrity, we'll assume validation catches missing classrooms
        // but if it passes validation, we'll use the ID. 
        // Note: 'exists' validation below ensures 'kelas' matches a name in 'classrooms' table.

        return new Student([
            'nis' => $row['nis'],
            'name' => $row['nama_lengkap'],
            'classroom_id' => $classroom ? $classroom->id : null,
            'status' => $this->mapStatus($row['status']),
            'total_points' => 0,
        ]);
    }

    public function rules(): array
    {
        return [
            'nis' => 'required|unique:students,nis',
            'nama_lengkap' => 'required',
            'kelas' => 'required|exists:classrooms,name',
            'status' => 'required',
        ];
    }

    public function customValidationMessages()
    {
        return [
            'nis.unique' => 'NIS :input sudah terdaftar.',
            'kelas.exists' => 'Kelas :input tidak ditemukan di sistem.',
        ];
    }

    private function mapStatus($status)
    {
        $map = [
            'aktif' => 'active',
            'lulus' => 'graduated',
            'pindah' => 'moved',
            'drop out' => 'dropped_out',
            'drop_out' => 'dropped_out',
            'active' => 'active',
            'graduated' => 'graduated',
            'moved' => 'moved',
            'dropped_out' => 'dropped_out',
        ];
        return $map[strtolower($status)] ?? 'active';
    }
}
