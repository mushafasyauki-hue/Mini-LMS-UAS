<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    // Daftar semua kelas (mahasiswa bisa cari & join)
    public function index(Request $request)
    {
        $courses = Course::with('dosen')
            ->when($request->q, fn ($q, $s) => $q->where('nama', 'like', "%$s%")->orWhere('kode', 'like', "%$s%"))
            ->latest()->paginate(9)->withQueryString();

        $joined = $request->user()->enrolledCourses()->pluck('courses.id')->all();

        return view('courses.index', compact('courses', 'joined'));
    }

    public function create()
    {
        return view('courses.form', ['course' => new Course]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);
        $data['kode'] = strtoupper(Str::random(6));
        $request->user()->ownedCourses()->create($data);

        return redirect()->route('dashboard')->with('success', 'Kelas berhasil dibuat.');
    }

    public function show(Course $course)
    {
        $this->authorizeAccess($course);
        $course->load(['dosen', 'materials']);
        if (auth()->user()->isDosen()) {
            $course->load(['assignments' => fn ($q) => $q->withCount('submissions')]);
            $students = $course->students;
        } else {
            // sertakan hanya pengumpulan milik mahasiswa yang sedang login
            $course->load(['assignments.submissions' => fn ($q) => $q->where('user_id', auth()->id())]);
            $students = collect();
        }

        return view('courses.show', compact('course', 'students'));
    }

    public function edit(Course $course)
    {
        $this->authorizeOwner($course);

        return view('courses.form', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $this->authorizeOwner($course);
        $course->update($request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]));

        return redirect()->route('courses.show', $course)->with('success', 'Kelas diperbarui.');
    }

    public function destroy(Course $course)
    {
        $this->authorizeOwner($course);
        $course->delete();

        return redirect()->route('dashboard')->with('success', 'Kelas dihapus.');
    }

    // Mahasiswa join kelas dengan kode
    public function join(Request $request)
    {
        $request->validate(['kode' => 'required|string']);
        $course = Course::where('kode', strtoupper($request->kode))->first();

        if (! $course) {
            return back()->withErrors(['kode' => 'Kode kelas tidak ditemukan.']);
        }

        $request->user()->enrolledCourses()->syncWithoutDetaching([$course->id]);

        return redirect()->route('courses.show', $course)->with('success', 'Berhasil bergabung ke kelas.');
    }

    public function leave(Course $course)
    {
        auth()->user()->enrolledCourses()->detach($course->id);

        return redirect()->route('dashboard')->with('success', 'Anda keluar dari kelas.');
    }

    private function authorizeOwner(Course $course): void
    {
        abort_unless($course->dosen_id === auth()->id(), 403);
    }

    private function authorizeAccess(Course $course): void
    {
        $user = auth()->user();
        $ok = $user->isDosen()
            ? $course->dosen_id === $user->id
            : $course->students()->where('users.id', $user->id)->exists();
        abort_unless($ok, 403, 'Anda belum tergabung di kelas ini.');
    }
}
