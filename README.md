# CV Laravel

Aplikasi CV dan portofolio Raditya Reza Pratama, dimigrasikan ke Laravel. Tampilan memakai `public/style.css` dan `public/script.js` yang disalin dari aset PHP native; proses build npm/Node tidak diperlukan.

## Menjalankan aplikasi

1. Pastikan PHP 8.3+ dengan ekstensi `pdo_mysql` dan `zip`, Composer, dan MySQL tersedia. Di XAMPP, aktifkan `extension=zip` pada `C:\xampp\php\php.ini` jika belum aktif, lalu buka ulang terminal.
2. Buat database MySQL `db_cv`.
3. Salin `.env.example` menjadi `.env`, lalu sesuaikan `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`.
4. Jalankan:

   ```powershell
   composer install
   php artisan key:generate
   php artisan migrate
   php artisan serve
   ```

5. Buka alamat yang ditampilkan Artisan. Halaman admin tersedia di `/admin/login`; akun admin yang sudah ada pada tabel `admin` tetap dapat digunakan.

Migrasi membuat tabel `skill`, `pesan_kontak`, dan `admin` hanya jika tabel tersebut belum ada, sehingga tabel dan data dari aplikasi lama tidak ditimpa. Untuk tabel admin baru, simpan password menggunakan hash Laravel. Pada XAMPP/Apache, arahkan document root ke folder `public`.

## Pengujian

```powershell
php artisan test
```
