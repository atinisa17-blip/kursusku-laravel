<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Participant;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportController extends Controller
{
    private function courseQuery(Request $request)
    {
        $query = Course::query();

        if ($request->filled('q')) {
            $keyword = trim($request->q);

            $query->where(function ($q) use ($keyword) {
                $q->where('code', 'like', "%{$keyword}%")
                    ->orWhere('name', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return $query->latest();
    }

    private function participantQuery(Request $request)
    {
        $query = Participant::query();

        if ($request->filled('q')) {
            $keyword = trim($request->q);

            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%")
                    ->orWhere('phone', 'like', "%{$keyword}%");
            });
        }

        return $query->latest();
    }

    private function enrollmentQuery(Request $request)
    {
        $query = Enrollment::with(['participant', 'course']);

        if ($request->filled('q')) {
            $keyword = trim($request->q);

            $query->where(function ($q) use ($keyword) {
                $q->whereHas('participant', function ($participantQuery) use ($keyword) {
                    $participantQuery
                        ->where('name', 'like', "%{$keyword}%")
                        ->orWhere('email', 'like', "%{$keyword}%");
                })->orWhereHas('course', function ($courseQuery) use ($keyword) {
                    $courseQuery
                        ->where('name', 'like', "%{$keyword}%")
                        ->orWhere('code', 'like', "%{$keyword}%");
                });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return $query->latest();
    }

    // EXPORT KURSUS CSV
    public function coursesCsv(Request $request)
    {
        $courses = $this->courseQuery($request)->get();

        return response()->streamDownload(function () use ($courses) {
            $file = fopen('php://output', 'w');

            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, [
                'Kode', 'Nama Kursus', 'Deskripsi',
                'Biaya', 'Kuota', 'Tanggal Mulai', 'Status',
            ]);

            foreach ($courses as $course) {
                fputcsv($file, [
                    $course->code,
                    $course->name,
                    $course->description,
                    $course->fee,
                    $course->quota,
                    $course->start_date,
                    $course->status,
                ]);
            }

            fclose($file);
        }, 'data-kursus-' . date('Y-m-d') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    // EXPORT KURSUS PDF
    public function coursesPdf(Request $request)
    {
        $courses = $this->courseQuery($request)->get();

        $pdf = Pdf::loadView('exports.courses-pdf', compact('courses'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('data-kursus-' . date('Y-m-d') . '.pdf');
    }

    // EXPORT PESERTA CSV
    public function participantsCsv(Request $request)
    {
        $participants = $this->participantQuery($request)->get();

        return response()->streamDownload(function () use ($participants) {
            $file = fopen('php://output', 'w');

            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, ['Nama', 'Email', 'Telepon']);

            foreach ($participants as $participant) {
                fputcsv($file, [
                    $participant->name,
                    $participant->email,
                    $participant->phone,
                ]);
            }

            fclose($file);
        }, 'data-peserta-' . date('Y-m-d') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    // EXPORT PESERTA PDF
    public function participantsPdf(Request $request)
    {
        $participants = $this->participantQuery($request)->get();

        $pdf = Pdf::loadView(
            'exports.participants-pdf',
            compact('participants')
        )->setPaper('a4', 'landscape');

        return $pdf->download('data-peserta-' . date('Y-m-d') . '.pdf');
    }

    // EXPORT PENDAFTARAN CSV
    public function enrollmentsCsv(Request $request)
    {
        $enrollments = $this->enrollmentQuery($request)->get();

        return response()->streamDownload(function () use ($enrollments) {
            $file = fopen('php://output', 'w');

            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, [
                'Nama Peserta',
                'Email',
                'Nama Kursus',
                'Kode Kursus',
                'Status',
                'Tanggal Pendaftaran',
            ]);

            foreach ($enrollments as $enrollment) {
                fputcsv($file, [
                    $enrollment->participant?->name ?? '-',
                    $enrollment->participant?->email ?? '-',
                    $enrollment->course?->name ?? '-',
                    $enrollment->course?->code ?? '-',
                    $enrollment->status,
                    $enrollment->created_at?->format('d-m-Y H:i'),
                ]);
            }

            fclose($file);
        }, 'data-pendaftaran-' . date('Y-m-d') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    // EXPORT PENDAFTARAN PDF
    public function enrollmentsPdf(Request $request)
    {
        $enrollments = $this->enrollmentQuery($request)->get();

        $pdf = Pdf::loadView(
            'exports.enrollments-pdf',
            compact('enrollments')
        )->setPaper('a4', 'landscape');

        return $pdf->download(
            'data-pendaftaran-' . date('Y-m-d') . '.pdf'
        );
    }
}
