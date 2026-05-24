<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Student;
use App\Models\ViolationRecord;
use App\Models\Letter;
use App\Models\Counseling;
use Illuminate\Http\Request;

class StudentMoveController extends Controller
{
    public function index()
    {
        $classrooms = Classroom::orderBy('name')->get();
        return view('student-moves.index', compact('classrooms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'source_classroom_id' => 'required|exists:classrooms,id',
            'target_classroom_id' => 'required|string',
        ], [
            'source_classroom_id.required' => 'Kelas asal wajib dipilih.',
            'target_classroom_id.required' => 'Kelas tujuan wajib dipilih.',
        ]);

        $sourceClass = Classroom::find($request->source_classroom_id);

        if ($request->target_classroom_id === 'graduated') {
            // Get student IDs in source classroom
            $studentIds = Student::where('classroom_id', $request->source_classroom_id)->pluck('id');
            $count = $studentIds->count();

            // Permanently delete all dependent history records first
            ViolationRecord::whereIn('student_id', $studentIds)->delete();
            Letter::whereIn('student_id', $studentIds)->delete();
            Counseling::whereIn('student_id', $studentIds)->delete();

            // Permanently delete the students
            Student::whereIn('id', $studentIds)->delete();

            return redirect()->route('student-moves.index')
                ->with('success', "Berhasil meluluskan {$count} siswa dari kelas {$sourceClass->name}! Data siswa beserta seluruh riwayat pelanggaran/poin mereka telah dihapus secara permanen dari sistem.");
        }

        // Standard promotion
        $request->validate([
            'target_classroom_id' => 'exists:classrooms,id|different:source_classroom_id',
        ], [
            'target_classroom_id.exists' => 'Kelas tujuan tidak valid.',
            'target_classroom_id.different' => 'Kelas tujuan tidak boleh sama dengan kelas asal.',
        ]);

        $count = Student::where('classroom_id', $request->source_classroom_id)
            ->update(['classroom_id' => $request->target_classroom_id]);

        $targetClass = Classroom::find($request->target_classroom_id);

        return redirect()->route('student-moves.index')
            ->with('success', "Berhasil memindahkan {$count} siswa dari kelas {$sourceClass->name} ke kelas {$targetClass->name}!");
    }

    public function graduateAll12(Request $request)
    {
        abort_if(!auth()->user()->hasRole('super-admin'), 403, 'Aksi tidak diizinkan.');

        // Find all Grade 12 classrooms (starting with XII)
        $classrooms = Classroom::where('name', 'like', 'XII%')->pluck('id');

        // Get student IDs in XII classrooms
        $studentIds = Student::whereIn('classroom_id', $classrooms)->pluck('id');
        $count = $studentIds->count();

        // Permanently delete all dependent history records first
        ViolationRecord::whereIn('student_id', $studentIds)->delete();
        Letter::whereIn('student_id', $studentIds)->delete();
        Counseling::whereIn('student_id', $studentIds)->delete();

        // Permanently delete the students
        Student::whereIn('id', $studentIds)->delete();

        return redirect()->route('student-moves.index')
            ->with('success', "Berhasil meluluskan kelas XII! Sebanyak {$count} siswa kelas XII beserta seluruh riwayat poin/pelanggarannya telah dihapus permanen dari sistem.");
    }

    public function massPromote(Request $request)
    {
        abort_if(!auth()->user()->hasRole('super-admin'), 403, 'Aksi tidak diizinkan.');

        $request->validate([
            'major' => 'required|string',
        ]);

        $major = $request->major; // 'all' or specific e.g. 'TKJ', 'TSM'

        // Step 1: Graduate Grade 12 (XII) students first - by DELETING them completely!
        $classroomsQuery12 = Classroom::where('name', 'like', 'XII%');
        if ($major !== 'all') {
            $classroomsQuery12->where('name', 'like', "%{$major}%");
        }
        $classrooms12Ids = $classroomsQuery12->pluck('id');

        $student12Ids = Student::whereIn('classroom_id', $classrooms12Ids)->pluck('id');
        $graduatedCount = $student12Ids->count();

        // Clean up dependent history records
        ViolationRecord::whereIn('student_id', $student12Ids)->delete();
        Letter::whereIn('student_id', $student12Ids)->delete();
        Counseling::whereIn('student_id', $student12Ids)->delete();

        // Permanently delete Grade 12 students
        Student::whereIn('id', $student12Ids)->delete();

        // Step 2: Promote Grade 11 (XI) to Grade 12 (XII)
        $classroomsQuery11 = Classroom::where('name', 'like', 'XI%');
        if ($major !== 'all') {
            $classroomsQuery11->where('name', 'like', "%{$major}%");
        }
        $classrooms11 = $classroomsQuery11->get();
        $promotedTo12Count = 0;

        foreach ($classrooms11 as $class11) {
            // XI TKJ 1 -> XII TKJ 1
            $targetName = str_replace('XI', 'XII', $class11->name);
            $targetClass = Classroom::where('name', $targetName)->first();

            if ($targetClass) {
                $promotedTo12Count += Student::where('classroom_id', $class11->id)
                    ->update(['classroom_id' => $targetClass->id]);
            }
        }

        // Step 3: Promote Grade 10 (X) to Grade 11 (XI)
        $classroomsQuery10 = Classroom::where('name', 'like', 'X%')
            ->where('name', 'not like', 'XI%')
            ->where('name', 'not like', 'XII%');
        if ($major !== 'all') {
            $classroomsQuery10->where('name', 'like', "%{$major}%");
        }
        $classrooms10 = $classroomsQuery10->get();
        $promotedTo11Count = 0;

        foreach ($classrooms10 as $class10) {
            // X TKJ 1 -> XI TKJ 1
            $targetName = 'XI' . substr($class10->name, 1);
            $targetClass = Classroom::where('name', $targetName)->first();

            if ($targetClass) {
                $promotedTo11Count += Student::where('classroom_id', $class10->id)
                    ->update(['classroom_id' => $targetClass->id]);
            }
        }

        $majorLabel = $major === 'all' ? 'Semua Jurusan' : "Jurusan {$major}";

        return redirect()->route('student-moves.index')
            ->with('success', "Kenaikan Kelas Massal ({$majorLabel}) selesai diproses! Rincian: {$graduatedCount} siswa kelas XII telah Lulus & Dihapus permanen dari sistem, {$promotedTo12Count} siswa naik ke kelas XII, {$promotedTo11Count} siswa naik ke kelas XI.");
    }

    public function reset(Request $request)
    {
        // Only Super Admin can perform reset
        abort_if(!auth()->user()->hasRole('super-admin'), 403, 'Hanya Super Admin yang dapat mereset data laporan.');

        // Delete all reports/violations, warnings, and counseling records
        ViolationRecord::query()->delete();
        Letter::query()->delete();
        Counseling::query()->delete();

        // Reset all students' points to 0
        Student::query()->update(['total_points' => 0]);

        return redirect()->route('student-moves.index')
            ->with('success', 'Berhasil mereset semua laporan pelanggaran, konseling, surat peringatan, dan mengembalikan total poin semua siswa ke 0!');
    }
}
