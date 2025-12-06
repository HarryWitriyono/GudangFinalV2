# Gudang Final v2

Aplikasi contoh untuk pembelajaran:
- Pemrograman Web (PHP + MySQL, MVC sederhana, REST-like API, PWA dasar)
- Keamanan Sistem (password hashing, CSRF, prepared statements, session security)
- Kriptografi (sebagai dasar integrasi hashing/password)

## Cara Menjalankan

1. Copy folder `gudang_final_v2` ke dalam `htdocs` (XAMPP).
2. Import file SQL:
   - Buka phpMyAdmin
   - Buat database `gudang_final_v2`
   - Import file `sql/gudang_final_v2.sql`
3. Sesuaikan `BASE_URL` di `app/config/config.php` dengan folder di lokal Bapak.
4. Akses di browser:
   - `http://localhost/gudang_final_v2/index.php`
5. Login awal:
   - Email: `admin@example.com`
   - Password: `admin123`

Silakan kembangkan:
- Penambahan modul kriptografi (AES, RSA, dsb.)
- Penambahan log aktivitas
- Penambahan endpoint API yang lebih lengkap
