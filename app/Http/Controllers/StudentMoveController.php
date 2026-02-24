<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Student;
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
            'target_classroom_id' => 'required|exists:classrooms,id|different:source_classroom_id',
        ], [
            'source_classroom_id.required' => 'Kelas asal wajib dipilih.',
            'target_classroom_id.required' => 'Kelas tujuan wajib dipilih.',
            'target_classroom_id.different' => 'Kelas tujuan tidak boleh sama dengan kelas asal.',
        ]);

        $count = Student::where('classroom_id', $request->source_classroom_id)
            ->update(['classroom_id' => $request->target_classroom_id]);

        $sourceClass = Classroom::find($request->source_classroom_id);
        $targetClass = Classroom::find($request->target_classroom_id);

        return redirect()->route('student-moves.index')
            ->with('success', "Berhasil memindahkan {$count} siswa dari kelas {$sourceClass->name} ke kelas {$targetClass->name}!");
    }
}
