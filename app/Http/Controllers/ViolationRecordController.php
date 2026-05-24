<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\ViolationRecord;
use App\Models\Student;
use App\Models\ViolationCategory;
use App\Models\Classroom;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ViolationRecordController extends Controller
{
    /**
     * Show the scan page for fast violation input.
     */
    public function scan()
    {
        $categories = ViolationCategory::orderBy('points', 'asc')->orderBy('name', 'asc')->get();
        return view('violation-records.scan', compact('categories'));
    }

    /**
     * Search student by NIS for AJAX requests.
     */
    public function searchStudent(Request $request)
    {
        $request->validate([
            'nis' => 'required|string',
        ]);

        $student = Student::with('classroom')->where('nis', $request->nis)->first();

        if (!$student) {
            return response()->json(['message' => 'Siswa tidak ditemukan.'], 404);
        }

        return response()->json([
            'id' => $student->id,
            'name' => $student->name,
            'nis' => $student->nis,
            'classroom' => $student->classroom->name ?? '-',
            'total_points' => $student->total_points,
        ]);
    }
    public function searchStudentsManual(Request $request)
    {
        $request->validate([
            'query' => 'required|string|min:2',
        ]);

        $search = $request->get('query');

        $students = Student::with('classroom')
            ->where('name', 'like', "%{$search}%")
            ->orWhereHas('classroom', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })
            ->limit(10)
            ->get();

        return response()->json($students->map(function ($student) {
            return [
                'id' => $student->id,
                'name' => $student->name,
                'nis' => $student->nis,
                'classroom' => $student->classroom->name ?? '-',
                'total_points' => $student->total_points,
            ];
        }));
    }
    public function index(Request $request)
    {
        $query = ViolationRecord::with(['student.classroom', 'category', 'reporter']);

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->whereHas('student', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        // Filter: Category
        if ($request->filled('category_id')) {
            $query->where('violation_category_id', $request->category_id);
        }

        // Filter: Classroom (via student relation)
        if ($request->filled('classroom_id')) {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('classroom_id', $request->classroom_id);
            });
        }

        // Sorting
        $sort = $request->get('sort', 'incident_date');
        $direction = $request->get('direction', 'desc');
        $allowedSorts = ['incident_date', 'points'];
        if (in_array($sort, $allowedSorts)) {
            $query->orderBy($sort, $direction);
        }

        $records = $query->paginate(15)->withQueryString();
        $violationCategories = ViolationCategory::orderBy('points', 'asc')->orderBy('name', 'asc')->get();
        $classrooms = \App\Models\Classroom::orderBy('name')->get();

        return view('violation-records.index', compact('records', 'violationCategories', 'classrooms'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $students = Student::with('classroom')->orderBy('name')->get();
        $categories = ViolationCategory::orderBy('points', 'asc')->orderBy('name', 'asc')->get();
        return view('violation-records.create', compact('students', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'violation_category_id' => 'required|exists:violation_categories,id',
            'incident_date' => 'required|date|before_or_equal:today',
            'description' => 'nullable|string',
        ], [
            'student_id.required' => 'Siswa wajib dipilih.',
            'violation_category_id.required' => 'Jenis pelanggaran wajib dipilih.',
            'incident_date.required' => 'Tanggal kejadian wajib diisi.',
            'incident_date.before_or_equal' => 'Tanggal kejadian tidak boleh di masa depan.',
        ]);

        return DB::transaction(function () use ($validated, $request) {
            $category = ViolationCategory::findOrFail($validated['violation_category_id']);
            $student = Student::findOrFail($validated['student_id']);

            // Check if same violation exists for this student on this day
            $exists = ViolationRecord::where('student_id', $validated['student_id'])
                ->where('violation_category_id', $validated['violation_category_id'])
                ->where('incident_date', $validated['incident_date'])
                ->exists();

            if ($exists) {
                if ($request->wantsJson()) {
                    return response()->json(['message' => 'Pelanggaran yang sama sudah dicatat untuk siswa ini pada tanggal tersebut.'], 422);
                }
                return redirect()->back()->withErrors(['violation_category_id' => 'Pelanggaran yang sama sudah dicatat untuk siswa ini pada tanggal tersebut.'])->withInput();
            }

            // Create record
            $record = ViolationRecord::create([
                'student_id' => $validated['student_id'],
                'violation_category_id' => $validated['violation_category_id'],
                'reporter_id' => Auth::id(),
                'incident_date' => $validated['incident_date'],
                'points' => $category->points,
                'description' => $validated['description'],
            ]);

            // Update student total points
            $student->increment('total_points', $category->points);

            // Log Activity
            \App\Models\ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'add_violation',
                'description' => "Memberikan {$category->points} poin kepada {$student->name}",
                'subject_type' => \App\Models\Student::class,
                'subject_id' => $student->id,
                'properties' => [
                    'student_name' => $student->name,
                    'category' => $category->name,
                    'points' => $category->points,
                    'incident_date' => $validated['incident_date'],
                ],
            ]);

            if ($request->wantsJson()) {
                return response()->json(['message' => 'Pelanggaran berhasil dicatat!', 'points' => $student->total_points]);
            }

            return redirect()->route('violation-records.index')->with('success', 'Pelanggaran berhasil dicatat dan poin siswa telah diperbarui!');
        });
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ViolationRecord $violationRecord)
    {
        return DB::transaction(function () use ($violationRecord) {
            $student = $violationRecord->student;
            $category = $violationRecord->category;

            // Revert points
            $student->decrement('total_points', $violationRecord->points);

            // Log Activity before deletion (so we still have record data)
            \App\Models\ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'delete_violation',
                'description' => "Menghapus pelanggaran {$category->name} ({$violationRecord->points} poin) milik {$student->name}",
                'subject_type' => \App\Models\Student::class,
                'subject_id' => $student->id,
                'properties' => [
                    'student_name' => $student->name,
                    'category' => $category->name,
                    'points' => $violationRecord->points,
                    'incident_date' => $violationRecord->incident_date,
                ],
            ]);

            $violationRecord->delete();

            return redirect()->route('violation-records.index')->with('success', 'Catatan pelanggaran telah dihapus dan poin siswa telah dikurangi kembali.');
        });
    }
}
