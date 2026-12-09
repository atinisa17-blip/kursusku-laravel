<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Participant;
use App\Models\Enrollment;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 3 KPI dari database
        $totalPeserta = Participant::count();
        $totalKursus = Course::count();
        $totalPendaftaran = Enrollment::count();

        // Grafik jumlah pendaftaran per kursus
        $enrollmentPerCourse = Enrollment::query()
            ->join('courses', 'enrollments.course_id', '=', 'courses.id')
            ->select('courses.name as course_name')
            ->selectRaw('COUNT(enrollments.id) as total')
            ->groupBy('courses.id', 'courses.name')
            ->orderByDesc('total')
            ->get();

        // Grafik tren pendaftaran per bulan
        $enrollmentTrend = Enrollment::query()
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as bulan")
            ->selectRaw('COUNT(*) as total')
            ->whereNotNull('created_at')
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        return view('dashboard.index', compact(
            'totalPeserta',
            'totalKursus',
            'totalPendaftaran',
            'enrollmentPerCourse',
            'enrollmentTrend'
        ));
    }
}
