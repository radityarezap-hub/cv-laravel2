# CV Laravel

Aplikasi CV dan portofolio Raditya Reza Pratama, dimigrasikan ke Laravel. Tampilan memakai `public/style.css` dan `public/script.js` yang disalin dari aset PHP native; proses build npm/Node tidak diperlukan.

## Menjalankan aplikasi

1. Pastikan PHP 8.3+ dengan ekstensi `pdo_mysql` dan `zip`, Composer, dan MySQL tersedia. Di XAMPP, aktifkan `extension=zip` pada `C:\xampp\php\php.ini` jika belum aktif, lalu buka ulang terminal.
2. Buat database MySQL `db_cv`.
3. Salin `.env.example` menjadi `.env`, lalu isi kredensial database serta `SEED_ACCOUNT_1_NAME`, `SEED_ACCOUNT_1_EMAIL`, `SEED_ACCOUNT_1_PASSWORD`, `SEED_ACCOUNT_2_NAME`, `SEED_ACCOUNT_2_EMAIL`, dan `SEED_ACCOUNT_2_PASSWORD`.
4. Jalankan:

   ```powershell
   composer install
   php artisan key:generate
   php artisan migrate
   php artisan db:seed
   php artisan route:clear
   php artisan serve
   ```

5. Buka alamat yang ditampilkan Artisan. `/` adalah halaman login; setelah login pilih peran User atau Admin.

Tabel `users` bawaan Laravel menyimpan akun dengan nama, email unik, dan password hash. Migration baru menghapus kolom role dari `users`; migration lama tidak diubah. Peran Admin/User ditentukan hanya untuk sesi aktif setelah login. Tabel `admin` dari migrasi lama dibiarkan sebagai data legacy, tetapi tidak lagi dipakai oleh aplikasi. Seeder membuat atau memperbarui dua akun di `users` berdasarkan email dan aman dijalankan berulang kali.

Daftar akun baru di `/daftar`, atau login di `/` menggunakan email Gmail. Semua akun dapat memilih `/dashboard` (portofolio user) atau `/admin` (kelola skill, pesan, dan konten profil, pendidikan, pengalaman, serta proyek). Isi seluruh variabel `SEED_ACCOUNT_1_*` dan `SEED_ACCOUNT_2_*` sebelum menjalankan `db:seed`; seeder juga mengisi konten portofolio awal saat belum tersedia.

Pada XAMPP/Apache, arahkan document root ke folder `public`.

## Pengujian

```powershell
php artisan test
```
