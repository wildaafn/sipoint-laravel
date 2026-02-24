<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\Classroom;
use App\Models\ViolationRecord;
use App\Models\ViolationCategory;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_students' => Student::count(),
            'total_teachers' => Teacher::count(),
            'total_classrooms' => Classroom::count(),
            'total_violations_today' => ViolationRecord::whereDate('incident_date', today())->count(),
            'total_points_this_month' => ViolationRecord::whereMonth('incident_date', now()->month)
                ->whereYear('incident_date', now()->year)
                ->sum('points'),
        ];

        // Monthly trends for global chart
        $monthly_stats = ViolationRecord::select(
            \DB::raw('MONTH(incident_date) as month'),
            \DB::raw('COUNT(*) as count')
        )
            ->whereYear('incident_date', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Category distribution for doughnut chart
        $category_stats = ViolationCategory::withCount([
            'violationRecords' => function ($query) {
                $query->whereYear('incident_date', now()->year);
            }
        ])
            ->orderBy('violation_records_count', 'desc')
            ->limit(5)
            ->get();

        $top_violators = Student::with('classroom')
            ->where('total_points', '>', 0)
            ->orderBy('total_points', 'desc')
            ->limit(5)
            ->get();

        $recent_records = ViolationRecord::with(['student', 'category'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard', compact('stats', 'top_violators', 'recent_records', 'monthly_stats', 'category_stats'));
    }
}
