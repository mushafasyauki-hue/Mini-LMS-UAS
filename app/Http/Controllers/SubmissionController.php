<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SubmissionController extends Controller
{
    // Mahasiswa mengumpulkan / mengganti jawaban
    public function store(Request $request, Course $course, Assignment $assignment)
    {
        $user = $request->user();
        abort_unless($course->students()->where('users.id', $user->id)->exists(), 403);

        if (now()->gt($assignment->deadline)) {
            return back()->withErrors(['file' => 'Deadline sudah lewat.']);
        }

        $data = $request->validate([
            'file' => 'required|file|max:10240|mimes:pdf,doc,docx,zip,jpg,png,txt',
            'catatan' => 'nullable|string',
        ]);

        $existing = $assignment->submissions()->where('user_id', $user->id)->first();
        if ($existing) {
            Storage::disk('public')->delete($existing->file);
        }

        $path = $request->file('file')->store('submissions', 'public');
        $assignment->submissions()->updateOrCreate(
            ['user_id' => $user->id],
            ['file' => $path, 'catatan' => $data['catatan'] ?? null, 'nilai' => null, 'feedback' => null]
        );

        return back()->with('success', 'Tugas berhasil dikumpulkan.');
    }

    // Dosen memberi nilai
    public function grade(Request $request, Course $course, Assignment $assignment, Submission $submission)
    {
        abort_unless($course->dosen_id === $request->user()->id && $submission->assignment_id === $assignment->id, 403);

        $submission->update($request->validate([
            'nilai' => 'required|integer|min:0|max:100',
            'feedback' => 'nullable|string',
        ]));

        return back()->with('success', 'Nilai disimpan.');
    }

    // Unduh jawaban: dosen pemilik kelas atau mahasiswa pemilik jawaban
    public function download(Course $course, Assignment $assignment, Submission $submission)
    {
        abort_unless($assignment->course_id === $course->id && $submission->assignment_id === $assignment->id, 404);
        $user = auth()->user();
        $allowed = $course->dosen_id === $user->id || $submission->user_id === $user->id;
        abort_unless($allowed, 403);
        abort_unless(Storage::disk('public')->exists($submission->file), 404, 'File tidak ditemukan.');

        $ext = pathinfo($submission->file, PATHINFO_EXTENSION);
        $name = Str::slug($submission->user->name.' '.$assignment->judul).'.'.$ext;

        return Storage::disk('public')->download($submission->file, $name);
    }
}
