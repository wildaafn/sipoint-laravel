<?php

namespace App\Http\Controllers;

use App\Models\Counseling;
use App\Models\Student;
use Illuminate\Http\Request;

class CounselingController extends Controller
{
    public function index()
    {
        $counselings = Counseling::with(['student.classroom', 'counselor'])
            ->latest('date')
            ->paginate(10);
        return view('counselings.index', compact('counselings'));
    }

    public function create(Request $request)
    {
        $students = Student::with('classroom')->get();
        $selected_student_id = $request->query('student_id');
        return view('counselings.create', compact('students', 'selected_student_id'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'date' => 'required|date',
            'topic' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'status' => 'required|in:Selesai,Dalam Proses,Tindak Lanjut',
        ]);

        $validated['counselor_id'] = auth()->id();

        Counseling::create($validated);

        return redirect()->route('counselings.index')->with('success', 'Data konseling berhasil ditambahkan.');
    }

    public function show(Counseling $counseling)
    {
        $counseling->load(['student.classroom', 'counselor']);
        return view('counselings.show', compact('counseling'));
    }

    public function edit(Counseling $counseling)
    {
        $students = Student::with('classroom')->get();
        return view('counselings.edit', compact('counseling', 'students'));
    }

    public function update(Request $request, Counseling $counseling)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'date' => 'required|date',
            'topic' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'status' => 'required|in:Selesai,Dalam Proses,Tindak Lanjut',
        ]);

        $counseling->update($validated);

        return redirect()->route('counselings.index')->with('success', 'Data konseling berhasil diperbarui.');
    }

    public function destroy(Counseling $counseling)
    {
        $counseling->delete();
        return redirect()->route('counselings.index')->with('success', 'Data konseling berhasil dihapus.');
    }
}
