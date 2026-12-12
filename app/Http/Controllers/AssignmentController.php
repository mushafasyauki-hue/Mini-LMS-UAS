<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AssignmentController extends Controller
{
    public function create(Course $course)
    {
        $this->owner($course);

        return view('assignments.form', ['course' => $course, 'assignment' => new Assignment]);
    }

    public function store(Request $request, Course $course)
    {
        $this->owner($course);
        $data = $this->validated($request);
        if ($request->hasFile('file')) {
            $data['file'] = $request->file('file')->store('assignments', 'public');
        }
        $course->assignments()->create($data);

        return redirect()->route('courses.show', $course)->with('success', 'Tugas dibuat.');
    }

    public function show(Course $course, Assignment $assignment)
    {
        $user = auth()->user();
        if ($user->isDosen()) {
            $this->owner($course);
            $assignment->load('submissions.user');

            return view('assignments.show', compact('course', 'assignment'));
        }

        abort_unless($course->students()->where('users.id', $user->id)->exists(), 403);
        $submission = $assignment->submissions()->where('user_id', $user->id)->first();

        return view('assignments.show', compact('course', 'assignment', 'submission'));
    }

    public function edit(Course $course, Assignment $assignment)
    {
        $this->owner($course);

        return view('assignments.form', compact('course', 'assignment'));
    }

    public function update(Request $request, Course $course, Assignment $assignment)
    {
        $this->owner($course);
        $data = $this->validated($request);
        if ($request->hasFile('file')) {
            if ($assignment->file) {
                Storage::disk('public')->delete($assignment->file);
            }
            $data['file'] = $request->file('file')->store('assignments', 'public');
        }
        $assignment->update($data);

        return redirect()->route('assignments.show', [$course, $assignment])->with('success', 'Tugas diperbarui.');
    }

    public function destroy(Course $course, Assignment $assignment)
    {
        $this->owner($course);
        if ($assignment->file) {
            Storage::disk('public')->delete($assignment->file);
        }
        $assignment->delete();

        return redirect()->route('courses.show', $course)->with('success', 'Tugas dihapus.');
    }

    public function download(Course $course, Assignment $assignment)
    {
        abort_unless($assignment->course_id === $course->id, 404);
        $user = auth()->user();
        $allowed = $user->isDosen()
            ? $course->dosen_id === $user->id
            : $course->students()->where('users.id', $user->id)->exists();
        abort_unless($allowed, 403, 'Anda belum tergabung di kelas ini.');
        abort_unless($assignment->file && Storage::disk('public')->exists($assignment->file), 404, 'File tidak ditemukan.');

        $ext = pathinfo($assignment->file, PATHINFO_EXTENSION);

        return Storage::disk('public')->download($assignment->file, Str::slug($assignment->judul).'.'.$ext);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'deadline' => 'required|date',
            'file' => 'nullable|file|max:10240|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip,jpg,png,txt',
        ]);
    }

    private function owner(Course $course): void
    {
        abort_unless($course->dosen_id === auth()->id(), 403);
    }
}
