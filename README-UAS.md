# Project Company Profile J2M - Backend UAS

Project ini menggunakan project Company Profile asli sebagai dasar. Tampilan halaman publik dipertahankan, kemudian ditambahkan backend admin mengikuti struktur dan tampilan contoh project.

## Instalasi
1. Jalankan `composer install`
2. Atur koneksi database pada `.env`
3. Jalankan `php artisan key:generate` jika APP_KEY belum tersedia
4. Jalankan `php artisan migrate`
5. Jalankan `php artisan db:seed --class=AdminUserSeeder`
6. Jalankan `php artisan serve`

## Login Admin
- URL: `/login`
- Email: `admin@j2m.com`
- Password: `J2mAdmin123!`

Ganti password setelah login pertama sebelum aplikasi dipublikasikan.

## Menu Backend
- Dashboard Admin
- CRUD Project (tambah, lihat, ubah, hapus)
- Upload gambar project
- Export laporan PDF seluruh project dan PDF per project
- Login dan logout dengan session Laravel

Paket PDF dan Sanctum ditambahkan pada composer.json. Jalankan `composer install` untuk memasangnya.
