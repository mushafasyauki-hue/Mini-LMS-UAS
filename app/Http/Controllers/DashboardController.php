<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Submission;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $toGrade = 0;
        $todo = collect();

        if ($user->isDosen()) {
            $courses = $user->ownedCourses()->withCount(['students', 'materials', 'assignments'])->latest()->get();
            // jumlah jawaban mahasiswa yang belum diberi nilai
            $toGrade = Submission::whereNull('nilai')
                ->whereHas('assignment.course', fn ($q) => $q->where('dosen_id', $user->id))
                ->count();
        } else {
            $courses = $user->enrolledCourses()->withCount(['materials', 'assignments'])->with('dosen')->latest()->get();
            // tugas yang belum dikumpulkan dan belum lewat deadline
            $todo = Assignment::whereIn('course_id', $courses->pluck('id'))
                ->where('deadline', '>', now())
                ->whereDoesntHave('submissions', fn ($q) => $q->where('user_id', $user->id))
                ->with('course')->orderBy('deadline')->take(5)->get();
        }

        return view('dashboard', compact('courses', 'toGrade', 'todo'));
    }
}
