<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LmsTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_dan_login(): void
    {
        $this->post('/register', [
            'name' => 'Budi', 'email' => 'budi@test.com', 'role' => 'mahasiswa',
            'password' => 'secret123', 'password_confirmation' => 'secret123',
        ])->assertRedirect('/dashboard');
        $this->post('/logout');
        $this->post('/login', ['email' => 'budi@test.com', 'password' => 'secret123'])->assertRedirect('/dashboard');
        $this->post('/logout');
        $this->post('/login', ['email' => 'budi@test.com', 'password' => 'salah'])->assertSessionHasErrors('email');
    }

    public function test_alur_dosen_dan_mahasiswa(): void
    {
        Storage::fake('public');
        $dosen = User::factory()->create(['role' => 'dosen']);
        $mhs = User::factory()->create(['role' => 'mahasiswa']);

        $this->actingAs($dosen)->post('/courses', ['nama' => 'Web', 'deskripsi' => 'x'])->assertRedirect('/dashboard');
        $course = Course::first();

        $this->actingAs($dosen)->post("/courses/{$course->id}/materials", [
            'judul' => 'M1', 'file' => UploadedFile::fake()->create('a.pdf', 100),
        ])->assertRedirect();
        $this->actingAs($dosen)->post("/courses/{$course->id}/assignments", [
            'judul' => 'T1', 'deadline' => now()->addDay()->format('Y-m-d H:i:s'),
        ])->assertRedirect();
        $assignment = $course->assignments()->first();

        // mahasiswa belum join -> ditolak
        $this->actingAs($mhs)->get("/courses/{$course->id}")->assertForbidden();
        $this->actingAs($mhs)->post('/courses/join', ['kode' => $course->kode])->assertRedirect();
        $this->actingAs($mhs)->get("/courses/{$course->id}")->assertOk()->assertSee('M1');
        $this->actingAs($mhs)->get("/courses/{$course->id}/assignments/{$assignment->id}")->assertOk();

        $this->actingAs($mhs)->post("/courses/{$course->id}/assignments/{$assignment->id}/submit", [
            'file' => UploadedFile::fake()->create('jawab.pdf', 50),
        ])->assertSessionHasNoErrors();
        $sub = $assignment->submissions()->first();
        $this->assertNotNull($sub);

        $this->actingAs($dosen)->get("/courses/{$course->id}/assignments/{$assignment->id}")->assertOk();
        $this->actingAs($dosen)->put("/courses/{$course->id}/assignments/{$assignment->id}/submissions/{$sub->id}", [
            'nilai' => 90, 'feedback' => 'Bagus',
        ])->assertSessionHasNoErrors();
        $this->assertSame(90, $sub->fresh()->nilai);

        // role guard
        $this->actingAs($mhs)->get('/courses/create')->assertForbidden();
        $this->actingAs($mhs)->get('/dashboard')->assertOk();
        $this->actingAs($dosen)->get('/dashboard')->assertOk()->assertSee('Web');
    }

    public function test_unduh_file_materi_dan_jawaban(): void
    {
        Storage::fake('public');
        $dosen = User::factory()->create(['role' => 'dosen']);
        $mhs = User::factory()->create(['role' => 'mahasiswa']);
        $lain = User::factory()->create(['role' => 'mahasiswa']);

        $course = Course::create(['dosen_id' => $dosen->id, 'nama' => 'Web', 'kode' => 'ABC123']);
        $course->students()->attach($mhs->id);
        $this->actingAs($dosen)->post("/courses/{$course->id}/materials", [
            'judul' => 'Modul Satu', 'file' => UploadedFile::fake()->create('modul.pdf', 50),
        ]);
        $material = $course->materials()->first();
        $url = "/courses/{$course->id}/materials/{$material->id}/download";

        $this->actingAs($mhs)->get($url)->assertOk()->assertDownload('modul-satu.pdf');
        $this->actingAs($dosen)->get($url)->assertOk();
        $this->actingAs($lain)->get($url)->assertForbidden();

        $assignment = $course->assignments()->create(['judul' => 'T1', 'deadline' => now()->addDay()]);
        $this->actingAs($mhs)->post("/courses/{$course->id}/assignments/{$assignment->id}/submit", [
            'file' => UploadedFile::fake()->create('jawab.pdf', 20),
        ]);
        $sub = $assignment->submissions()->first();
        $url = "/courses/{$course->id}/assignments/{$assignment->id}/submissions/{$sub->id}/download";

        $this->actingAs($mhs)->get($url)->assertOk()->assertDownload();
        $this->actingAs($dosen)->get($url)->assertOk();
        $this->actingAs($lain)->get($url)->assertForbidden();
    }

    public function test_dosen_lampirkan_file_soal_dan_mahasiswa_bisa_unduh(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        $dosen = \App\Models\User::factory()->create(['role' => 'dosen']);
        $mhs = \App\Models\User::factory()->create(['role' => 'mahasiswa']);
        $lain = \App\Models\User::factory()->create(['role' => 'mahasiswa']);
        $course = \App\Models\Course::create(['dosen_id' => $dosen->id, 'nama' => 'Web', 'kode' => 'ABC123']);
        $course->students()->attach($mhs->id);

        $file = \Illuminate\Http\UploadedFile::fake()->create('modul.docx', 800, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');
        $this->actingAs($dosen)->post(route('courses.assignments.store', $course), [
            'judul' => 'Praktikum 12', 'deskripsi' => 'Kerjakan modul.', 'deadline' => now()->addDay()->format('Y-m-d H:i'), 'file' => $file,
        ])->assertRedirect();
        $a = $course->assignments()->first();
        $this->assertNotNull($a->file);

        $this->actingAs($dosen)->get(route('assignments.download', [$course, $a]))->assertOk()->assertDownload('praktikum-12.docx');
        $this->actingAs($mhs)->get(route('assignments.download', [$course, $a]))->assertOk()->assertDownload('praktikum-12.docx');
        $this->actingAs($lain)->get(route('assignments.download', [$course, $a]))->assertForbidden();
    }
}
