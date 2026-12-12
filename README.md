# Mini LMS

Learning Management System sederhana berbasis **Laravel**, **MySQL**, dan **Bootstrap 5** untuk tugas UAS.

Aplikasi ini memiliki dua peran:

- **Dosen**: membuat kelas (dengan kode kelas otomatis), mengunggah materi, membuat tugas beserta file soal, dan memberi nilai serta feedback.
- **Mahasiswa**: bergabung ke kelas dengan kode, mengunduh materi dan soal, mengumpulkan tugas sebelum deadline, dan melihat nilai.

## Fitur

- Register dan login dengan pilihan peran (dosen / mahasiswa)
- CRUD kelas, materi, dan tugas (khusus dosen pemilik kelas)
- Join kelas memakai kode 6 karakter
- Upload file materi, file soal, dan jawaban; unduh lewat controller dengan pengecekan hak akses
- Pengumpulan tugas dengan batas deadline; mahasiswa bisa mengirim ulang sebelum deadline
- Penilaian 0–100 dan feedback dari dosen
- Dashboard berbeda untuk dosen dan mahasiswa
- Pencarian kelas dan pagination

## Teknologi

- PHP 8.3+ dan Laravel
- MySQL / MariaDB (phpMyAdmin)
- Bootstrap 5 (disimpan lokal di `public/`)

## Cara menjalankan

1. Clone repository ini, lalu install dependency:

   ```bash
   composer install
   ```

2. Salin file environment dan buat app key:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. Buat database bernama `lms` di phpMyAdmin. Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` di `.env` bila perlu.

4. Jalankan migration beserta data contoh, lalu buat link storage:

   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

5. Jalankan server, lalu buka http://127.0.0.1:8000:

   ```bash
   php artisan serve
   ```

## Akun demo

| Peran | Email | Password |
|---|---|---|
| Dosen | dosen@lms.test | password |
| Mahasiswa | mahasiswa@lms.test | password |

Kelas contoh: **Pemrograman Web**, kode `WEB101`.

## Testing

```bash
php artisan test
```
