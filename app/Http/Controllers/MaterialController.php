<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MaterialController extends Controller
{
    public function create(Course $course)
    {
        $this->owner($course);

        return view('materials.form', ['course' => $course, 'material' => new Material]);
    }

    public function store(Request $request, Course $course)
    {
        $this->owner($course);
        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'file' => 'nullable|file|max:10240|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip,jpg,png,mp4',
        ]);
        if ($request->hasFile('file')) {
            $data['file'] = $request->file('file')->store('materials', 'public');
        }
        $course->materials()->create($data);

        return redirect()->route('courses.show', $course)->with('success', 'Materi ditambahkan.');
    }

    public function edit(Course $course, Material $material)
    {
        $this->owner($course);

        return view('materials.form', compact('course', 'material'));
    }

    public function update(Request $request, Course $course, Material $material)
    {
        $this->owner($course);
        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'file' => 'nullable|file|max:10240|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip,jpg,png,mp4',
        ]);
        if ($request->hasFile('file')) {
            if ($material->file) {
                Storage::disk('public')->delete($material->file);
            }
            $data['file'] = $request->file('file')->store('materials', 'public');
        }
        $material->update($data);

        return redirect()->route('courses.show', $course)->with('success', 'Materi diperbarui.');
    }

    public function destroy(Course $course, Material $material)
    {
        $this->owner($course);
        if ($material->file) {
            Storage::disk('public')->delete($material->file);
        }
        $material->delete();

        return back()->with('success', 'Materi dihapus.');
    }

    // Unduh file materi: dosen pemilik kelas atau mahasiswa yang tergabung
    public function download(Course $course, Material $material)
    {
        abort_unless($material->course_id === $course->id, 404);
        $user = auth()->user();
        $allowed = $user->isDosen()
            ? $course->dosen_id === $user->id
            : $course->students()->where('users.id', $user->id)->exists();
        abort_unless($allowed, 403, 'Anda belum tergabung di kelas ini.');
        abort_unless($material->file && Storage::disk('public')->exists($material->file), 404, 'File tidak ditemukan.');

        $ext = pathinfo($material->file, PATHINFO_EXTENSION);

        return Storage::disk('public')->download($material->file, Str::slug($material->judul).'.'.$ext);
    }

    private function owner(Course $course): void
    {
        abort_unless($course->dosen_id === auth()->id(), 403);
    }
}
