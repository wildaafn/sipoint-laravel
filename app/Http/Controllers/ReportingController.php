<?php

namespace App\Http\Controllers;

use App\Models\ViolationRecord;
use App\Models\Classroom;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportingController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        abort_if(!$user->hasAnyRole(['super-admin', 'gds', 'guru-bk', 'wali-kelas']), 403, 'Aksi tidak diizinkan.');
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());
        $classroomId = $request->input('classroom_id');

        // 1. Class Summary Query (with filtering)
        $query = Classroom::withCount([
            'students as violation_count' => function ($q) use ($startDate, $endDate) {
                $q->join('violation_records', 'students.id', '=', 'violation_records.student_id')
                    ->whereBetween('violation_records.incident_date', [$startDate, $endDate]);
            }
        ]);

        // Role-based Filtering
        if ($user->hasRole('wali-kelas') && !$user->hasRole(['super-admin', 'guru-bk'])) {
            $teacher = $user->teacher;
            if ($teacher) {
                $query->where('teacher_id', $teacher->id);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        if ($classroomId) {
            $query->where('id', $classroomId);
        }

        $class_summary = $query->get();

        // 2. Monthly Stats for the Chart (Fixed for current year/context)
        $monthly_stats = ViolationRecord::select(
            DB::raw('MONTH(incident_date) as month'),
            DB::raw('COUNT(*) as count'),
            DB::raw('SUM(points) as total_points')
        )
            ->whereBetween('incident_date', [now()->startOfYear(), now()])
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // 3. Global Top Violators (for the new Dashboard)
        $top_violators = Student::with('classroom')
            ->withSum([
                'violationRecords as total_points' => function ($q) use ($startDate, $endDate) {
                    $q->whereBetween('incident_date', [$startDate, $endDate]);
                }
            ], 'points')
            ->having('total_points', '>', 0)
            ->orderByDesc('total_points')
            ->take(5)
            ->get();

        return view('reporting.index', compact('class_summary', 'monthly_stats', 'top_violators', 'startDate', 'endDate', 'classroomId'));
    }
    public function show(Classroom $classroom, Request $request)
    {
        $user = auth()->user();
        abort_if(!$user->hasAnyRole(['super-admin', 'gds', 'guru-bk', 'wali-kelas']), 403, 'Aksi tidak diizinkan.');
        if ($user->hasRole('wali-kelas') && !$user->hasRole(['super-admin', 'guru-bk'])) {
            $teacher = $user->teacher;
            if (!$teacher || $teacher->id !== $classroom->teacher_id) {
                abort(403, 'Anda tidak memiliki akses ke laporan kelas ini.');
            }
        }

        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());

        // 1. Violation Categories Distribution
        $category_stats = DB::table('violation_records')
            ->join('students', 'violation_records.student_id', '=', 'students.id')
            ->join('violation_categories', 'violation_records.violation_category_id', '=', 'violation_categories.id')
            ->where('students.classroom_id', $classroom->id)
            ->whereBetween('violation_records.incident_date', [$startDate, $endDate])
            ->select('violation_categories.name', DB::raw('count(*) as count'))
            ->groupBy('violation_categories.name')
            ->get();

        // 2. Monthly Trend (for the context of the year)
        $monthly_trend = DB::table('violation_records')
            ->join('students', 'violation_records.student_id', '=', 'students.id')
            ->where('students.classroom_id', $classroom->id)
            ->whereYear('incident_date', now()->year)
            ->select(DB::raw('MONTH(incident_date) as month'), DB::raw('count(*) as count'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // 3. Top Violators in this class (within period)
        $top_students = Student::where('classroom_id', $classroom->id)
            ->withSum([
                'violationRecords as total_points' => function ($q) use ($startDate, $endDate) {
                    $q->whereBetween('incident_date', [$startDate, $endDate]);
                }
            ], 'points')
            ->having('total_points', '>', 0)
            ->orderByDesc('total_points')
            ->take(5)
            ->get();

        // 4. Recent Violations (within period)
        $recent_violations = ViolationRecord::with(['student', 'category'])
            ->whereHas('student', function ($q) use ($classroom) {
                $q->where('classroom_id', $classroom->id);
            })
            ->whereBetween('incident_date', [$startDate, $endDate])
            ->latest()
            ->take(10)
            ->get();

        // 5. Total Stats (within period)
        $total_stats = DB::table('violation_records')
            ->join('students', 'violation_records.student_id', '=', 'students.id')
            ->where('students.classroom_id', $classroom->id)
            ->whereBetween('violation_records.incident_date', [$startDate, $endDate])
            ->select(DB::raw('count(*) as total_violations'), DB::raw('sum(points) as total_points'))
            ->first();

        return view('reporting.detail', compact(
            'classroom',
            'category_stats',
            'monthly_trend',
            'top_students',
            'recent_violations',
            'total_stats',
            'startDate',
            'endDate'
        ));
    }
}
