<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $dosen = User::create([
            'name' => 'Dosen Demo', 'email' => 'dosen@lms.test',
            'password' => 'password', 'role' => 'dosen',
        ]);
        $mhs = User::create([
            'name' => 'Mahasiswa Demo', 'email' => 'mahasiswa@lms.test',
            'password' => 'password', 'role' => 'mahasiswa',
        ]);

        $course = Course::create([
            'dosen_id' => $dosen->id, 'nama' => 'Pemrograman Web',
            'kode' => 'WEB101', 'deskripsi' => 'Belajar Laravel dan MySQL.',
        ]);
        $course->students()->attach($mhs->id);
        $course->materials()->create(['judul' => 'Pengenalan Laravel', 'deskripsi' => 'MVC, routing, Blade.']);
        $course->assignments()->create([
            'judul' => 'Tugas 1: CRUD Sederhana', 'deskripsi' => 'Buat CRUD data buku.',
            'deadline' => now()->addDays(7),
        ]);
    }
}
