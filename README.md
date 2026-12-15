# Sistem Penilaian Kinerja Karyawan Berbasis KPI

Aplikasi web PHP + MySQL sesuai SRS (P1) dan diagram P2 sampai P7.

## Cara menjalankan (XAMPP)

1. Salin folder `kpi-app` ke `C:\xampp\htdocs\`.
2. Nyalakan Apache dan MySQL dari XAMPP Control Panel.
3. Buka phpMyAdmin (`http://localhost/phpmyadmin`), pilih tab Import, lalu impor `database/kpi_db.sql`. Database `kpi_db` akan dibuat otomatis beserta data contoh.
4. Salin `.env.example` menjadi `.env` (berkas `.env` tidak ikut di Git). Bawaannya `DB_USER=root` dan `DB_PASS` kosong, sesuai XAMPP.
5. Buka `http://localhost/kpi-app/public/`.

Tanpa XAMPP: jalankan `php -S localhost:8000 -t public` dari folder `kpi-app`, lalu buka `http://localhost:8000`.

## Akun contoh

| Username | Password | Role |
|---|---|---|
| admin | admin123 | Admin |
| penilai | penilai123 | Penilai |
| manajemen | manajemen123 | Manajemen |

Segera ganti password setelah login pertama lewat menu Pengguna & Hak Akses.

## Hak akses

- Admin: Data Karyawan, Template KPI, Periode, Pengguna & Hak Akses, Penilaian, Laporan.
- Penilai: Penilaian Kinerja, Laporan (hanya penilaian miliknya).
- Manajemen: Dashboard dan Laporan (semua data).

## Aturan yang diterapkan

- Total bobot pertanyaan aktif dalam satu template harus 100% sebelum template dapat disimpan.
- Pertanyaan yang sudah pernah dipakai penilaian tidak dihapus permanen, tetapi dinonaktifkan.
- Semua pertanyaan aktif harus dijawab sebelum penilaian dikirim.
- Satu karyawan hanya bisa dinilai sekali pada satu periode.
- Template dicocokkan dari divisi dan jabatan karyawan, lalu divisi saja, lalu template Semua Karyawan (General).
- Nilai akhir = jumlah dari (bobot x score jawaban / score tertinggi pertanyaan itu).
- Kategori kinerja (batasnya masih "to be determined" di SRS): 90 ke atas Sangat Baik, 75 sampai kurang dari 90 Baik, 60 sampai kurang dari 75 Cukup, di bawah 60 Kurang. Ubah di `PenilaianModel::kategori()`.
- Cetak laporan memakai fungsi cetak peramban (pilih Simpan sebagai PDF).

## Struktur folder

- `public/`: titik masuk `index.php`, CSS, dan JavaScript.
- `app/Core`, `app/Models`, `app/Controllers`, `app/Views`: inti, model, controller, dan tampilan.
- `database/kpi_db.sql`: skema dan data contoh.
- `.env`: pengaturan koneksi database.

Warna dan gaya tampilan ada di `public/css/app.css` (bagian `:root` di paling atas).

## Pembagian tugas

| Orang | Bagian | Branch |
|---|---|---|
| 1 | Fondasi (Core, routes, layout, CSS), Login, Dashboard, SQL | `orang-1-fondasi-akun` |
| 2 | Data Karyawan, Periode, Template KPI | `orang-2-data-master` |
| 3 | Penilaian Kinerja, Laporan, Pengguna & Hak Akses | `orang-3-penilaian-laporan` |

Aturan kerja: setiap orang hanya mengubah berkas bagiannya sendiri. `app/routes.php` dan `app/Views/layout/main.php` milik Orang 1, jadi bila butuh menu atau rute baru, minta lewat Orang 1. Kerja lewat branch masing-masing, lalu buka Pull Request ke `main`.
