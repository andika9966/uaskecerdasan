# uaskecerdasan — Web Belajar

## SiberSmart AI

Prototipe pembelajaran adaptif berbasis Laravel 12 dan SQLite. Target Laravel 12 dipilih agar kompatibel dengan PHP 8.2 yang tersedia pada mesin pengembangan. Antarmuka berbahasa Indonesia mencakup beranda, katalog/detail materi, kuis, hasil prediksi, rekomendasi adaptif, riwayat, dashboard guru, dan umpan balik.

## Persyaratan

- PHP 8.2 atau lebih baru dengan ekstensi `pdo_sqlite` dan `sqlite3` aktif.
- Composer 2.
- Koneksi internet saat memuat Tailwind CSS dan font Google dari CDN.

## Menyiapkan aplikasi (PowerShell)

```powershell
composer install
Copy-Item .env.example .env
New-Item -ItemType File -Force database/database.sqlite
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Buka `http://127.0.0.1:8000`, lalu masuk dengan nama dan kelas siswa. Login prototipe meminta nama dan kelas lalu menyimpannya di sesi; belum menggunakan kata sandi atau akun permanen. Jika `php artisan migrate` menyebut driver SQLite tidak ditemukan, aktifkan `extension=pdo_sqlite` dan `extension=sqlite3` pada `php.ini` yang dipakai oleh `php --ini`, lalu buka terminal baru.

## Hosting gratis (Render + Supabase)

Repository ini menyertakan `Dockerfile` dan `render.yaml` untuk deploy Laravel ke Render Free. Untuk hosting, aplikasi memakai PostgreSQL Supabase, bukan SQLite lokal, karena filesystem Render Free bersifat sementara. App dapat sleep setelah 15 menit tanpa trafik; request pertama setelah sleep dapat memerlukan waktu untuk bangun. Supabase Free dapat menjeda database setelah sekitar seminggu tidak aktif.

1. Buat project gratis di Supabase. Dari **Connect**, salin connection string **Session pooler** dan gunakan `sslmode=require`.
2. Buka Render **Blueprints**, hubungkan repository GitHub ini, lalu deploy `render.yaml`.
3. Saat diminta, isi `DB_URL` di dashboard Render dengan connection string Supabase. Jangan commit URL database atau password ke GitHub.
4. Blueprint membuat `APP_KEY` dan menyiapkan PostgreSQL. Saat service mulai, migrasi dan seeder dijalankan otomatis.

Setelah Render selesai deploy, gunakan URL `*.onrender.com` yang ditampilkan di dashboard. Jika database Supabase dijeda karena tidak aktif, aktifkan kembali project dari dashboard Supabase.

Seeder mengisi empat materi, lima belas soal kuis, dan sepuluh responden umpan balik berlabel demo. Data responden awal adalah data contoh, bukan hasil penelitian nyata. Tidak ada percobaan kuis demo; riwayat mulai terisi setelah siswa mengerjakan kuis. Saat memulai kuis, siswa memasukkan namanya sendiri. Mengirim form umpan balik akan menambah data baru.

## Prediksi dan fitur model

Fitur model sesuai contoh tugas: `nilai_kuis` (0–100), `waktu_pengerjaan` (detik), `jumlah_salah` (jumlah soal salah). Laravel mencoba menjalankan `predict.py` jika file `model_prediksi.pkl` tersedia. Jika model atau Python/joblib belum ada, kategori sementara dihitung dari skor (TINGGI ≥ 80, SEDANG ≥ 60, selain itu RENDAH). Rekomendasi level mengikuti kategori tersebut.

Pasang dependensi Python adapter bila akan menghubungkan model:

```powershell
python -m pip install joblib scikit-learn
```

Letakkan `model_prediksi.pkl` dari Tugas 4 di root proyek. Model harus menerima tiga fitur dalam urutan nilai kuis, waktu pengerjaan (detik), jumlah salah dan menghasilkan salah satu label `TINGGI`, `SEDANG`, atau `RENDAH`.

## Referensi tampilan

Sebelas berkas HTML Stitch diekstrak ke `stitch_sibersmart_ai_learning_app/` dan dipakai untuk menyelaraskan warna, tipografi, drawer, alur halaman, tiga materi, skenario soal phishing, komposisi kuis 15 soal, dan form lima skala evaluasi. HTML tersebut dipertahankan sebagai referensi; aplikasi aktif memakai Blade dan seluruh navigasi internal menggunakan named routes Laravel.
