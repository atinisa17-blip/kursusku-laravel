<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class EnrollmentController extends Controller
{
    // Menampilkan form pendaftaran Visitor
    public function create()
    {
        $courses = Course::where('status', 'open')
            ->orderBy('name')
            ->get();

        return view('enrollments.create', compact('courses'));
    }

    // Menyimpan pendaftaran Visitor
    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => [
                'required',
                Rule::exists('courses', 'id')->where('status', 'open'),
            ],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'photo' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'course_id.required' => 'Silakan pilih kursus.',
            'course_id.exists' => 'Kursus tidak tersedia atau sudah ditutup.',
            'name.required' => 'Nama peserta wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'photo.required' => 'Foto peserta wajib diunggah.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $participant = Participant::where('email', $validated['email'])->first();

        if ($participant) {
            $alreadyRegistered = Enrollment::where(
                'participant_id',
                $participant->id
            )->where('course_id', $validated['course_id'])->exists();

            if ($alreadyRegistered) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'email' => 'Email ini sudah terdaftar pada kursus tersebut.',
                    ]);
            }
        }

        $photoPath = $request->file('photo')->store('participants', 'public');

        try {
            DB::transaction(function () use ($validated, $participant, $photoPath) {
                if (!$participant) {
                    $participant = Participant::create([
                        'name' => $validated['name'],
                        'email' => $validated['email'],
                        'phone' => $validated['phone'] ?? null,
                        'photo' => $photoPath,
                    ]);
                } else {
                    $participant->update([
                        'name' => $validated['name'],
                        'phone' => $validated['phone'] ?? null,
                        'photo' => $photoPath,
                    ]);
                }

                Enrollment::create([
                    'participant_id' => $participant->id,
                    'course_id' => $validated['course_id'],
                    'status' => 'registered',
                ]);
            });
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($photoPath);
            throw $e;
        }

        return redirect()
            ->route('enrollments.create')
            ->with('success', 'Pendaftaran berhasil dikirim. Terima kasih!');
    }

    // Menampilkan laporan pendaftaran untuk Admin dan Operator
    public function index(Request $request)
    {
        $query = Enrollment::with([
            'participant',
            'course',
        ]);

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

        $enrollments = $query->latest()->get();

        return view('enrollments.index', compact('enrollments'));
    }
}
