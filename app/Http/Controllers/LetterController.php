<?php

namespace App\Http\Controllers;

use App\Models\Letter;
use App\Models\Student;
use Illuminate\Http\Request;

class LetterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $letters = Letter::with(['student.classroom'])->latest()->paginate(10);
        return view('letters.index', compact('letters'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // 1. Get all students with their total points
        $students = \App\Models\Student::withSum('violationRecords', 'points')
            ->with(['letters', 'classroom'])
            ->get();

        // 2. Filter students who need SP
        $suggested_students = $students->map(function ($student) {
            $points = $student->violation_records_sum_points ?? 0;
            $suggested_sp = null;

            // Logic SP (Can be moved to config later)
            if ($points >= 150) {
                // Check if already has SP3
                if (!$student->letters->where('type', 'SP3')->count()) {
                    $suggested_sp = 'SP3';
                }
            } elseif ($points >= 100) {
                if (!$student->letters->where('type', 'SP2')->count()) {
                    $suggested_sp = 'SP2';
                }
            } elseif ($points >= 50) {
                if (!$student->letters->where('type', 'SP1')->count()) {
                    $suggested_sp = 'SP1';
                }
            }

            $student->suggested_sp = $suggested_sp;
            $student->total_points = $points;
            return $student;
        })->filter(function ($student) {
            return $student->suggested_sp != null; // Only take students who need SP
        })->sortByDesc('total_points');

        // All students for manual selection
        $all_students = \App\Models\Student::with('classroom')->orderBy('name')->get();

        return view('letters.create', compact('suggested_students', 'all_students'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'type' => 'required|string',
            'rom_number' => 'required|string',
            'date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $letter = Letter::create($validated);

        return redirect()->route('letters.index')->with('success', 'Surat Peringatan berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Letter $letter)
    {
        $letter->load(['student.classroom', 'student.violationRecords']);
        return view('letters.show', compact('letter'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Letter $letter)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Letter $letter)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Letter $letter)
    {
        $letter->delete();
        return redirect()->route('letters.index')->with('success', 'Surat berhasil dihapus.');
    }
}
