<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ClassroomTemplateExport;
use App\Exports\ClassroomExport;

class ClassroomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Auto-populate empty major and level columns for clean SQL filtering/sorting
        $nullClassrooms = Classroom::whereNull('major')->orWhereNull('level')->get();
        foreach ($nullClassrooms as $class) {
            $parts = explode(' ', trim($class->name));
            $majorVal = null;
            $levelVal = null;

            if (count($parts) >= 1) {
                $first = strtoupper($parts[0]);
                if (in_array($first, ['X', 'XI', 'XII'])) {
                    $levelVal = $first;
                }
            }

            if (count($parts) >= 2) {
                $majorVal = $parts[1];
            }

            $class->update([
                'major' => $class->major ?? $majorVal,
                'level' => $class->level ?? $levelVal,
            ]);
        }

        $query = Classroom::with('teacher');

        // General Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('major', 'like', "%{$search}%")
                    ->orWhere('level', 'like', "%{$search}%");
            });
        }

        // Explicit Filters
        if ($request->filled('major')) {
            $query->where('major', $request->major);
        }

        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        // Sorting
        if ($request->has('sort') && $request->has('direction')) {
            $query->orderBy($request->sort, $request->direction);
        } else {
            $query->orderBy('level', 'asc')->orderBy('name', 'asc');
        }

        $classrooms = $query->paginate(15)->withQueryString();

        // Standard categories for SMK Islam 1 Blitar
        $majors = ['DPIB', 'TITL', 'TKR', 'TSM', 'TPM', 'TKJ'];
        $levels = ['X', 'XI', 'XII'];

        return view('classrooms.index', compact('classrooms', 'majors', 'levels'));
    }

    public function export()
    {
        return Excel::download(new ClassroomExport, 'data_kelas.xlsx', \Maatwebsite\Excel\Excel::XLSX);
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        try {
            Excel::import(new \App\Imports\ClassroomsImport, $request->file('file'));
            return redirect()->route('classrooms.index')->with('success', 'Data Kelas berhasil diimpor!');
        } catch (\Exception $e) {
            return redirect()->route('classrooms.index')->with('error', 'Gagal mengimpor data: ' . $e->getMessage());
        }
    }

    public function downloadTemplate()
    {
        return Excel::download(new ClassroomTemplateExport, 'template_kelas.xlsx', \Maatwebsite\Excel\Excel::XLSX);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $teachers = \App\Models\Teacher::orderBy('name')->get();
        return view('classrooms.create', compact('teachers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'major' => 'nullable|string|max:255',
            'level' => 'nullable|string|max:255',
            'teacher_id' => 'nullable|exists:teachers,id',
        ], [
            'name.required' => 'Nama kelas wajib diisi.',
            'teacher_id.exists' => 'Wali kelas yang dipilih tidak valid.',
        ]);

        Classroom::create($validated);

        return redirect()->route('classrooms.index')->with('success', 'Kelas berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Classroom $classroom)
    {
        $teachers = \App\Models\Teacher::orderBy('name')->get();
        return view('classrooms.edit', compact('classroom', 'teachers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Classroom $classroom)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'major' => 'nullable|string|max:255',
            'level' => 'nullable|string|max:255',
            'teacher_id' => 'nullable|exists:teachers,id',
        ], [
            'name.required' => 'Nama kelas wajib diisi.',
            'teacher_id.exists' => 'Wali kelas yang dipilih tidak valid.',
        ]);

        $classroom->update($validated);

        return redirect()->route('classrooms.index')->with('success', 'Kelas berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Classroom $classroom)
    {
        $classroom->delete();

        return redirect()->route('classrooms.index')->with('success', 'Kelas berhasil dihapus!');
    }
}
