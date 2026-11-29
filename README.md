# Sistem Informasi Perpustakaan Sederhana

Aplikasi web berbasis Laravel untuk mengelola data buku, kategori, anggota, user, serta transaksi peminjaman dan pengembalian buku. Aplikasi ini dibuat untuk kebutuhan administrasi internal perpustakaan dengan dua peran pengguna, yaitu Admin dan Petugas.

Tampilan menggunakan Bootstrap 5 melalui CDN dan database SQLite sehingga aplikasi dapat langsung dijalankan tanpa konfigurasi server database tambahan.

## Fitur

- Login dan logout dengan pembatasan akses berdasarkan role.
- Dashboard berisi jumlah judul buku, jumlah stok buku, jumlah member, dan jumlah transaksi yang sedang dipinjam.
- Manajemen user: daftar, tambah, edit, hapus, dan penentuan role.
- Manajemen kategori: daftar, tambah, edit, dan hapus.
- Manajemen buku: daftar, detail, tambah, edit, dan hapus.
- Manajemen anggota: daftar, detail beserta riwayat peminjaman, tambah, edit, dan hapus.
- Transaksi peminjaman dengan satu atau beberapa buku dalam satu transaksi.
- Jatuh tempo otomatis 7 hari setelah tanggal pinjam.
- Pengurangan stok saat buku dipinjam dan penambahan stok saat buku dikembalikan.
- Pencegahan penghapusan data yang masih terkait dengan transaksi atau data lain.

## Hak Akses

| Menu | Admin | Petugas |
| --- | --- | --- |
| Dashboard | Ya | Ya |
| Manajemen User | Ya | Tidak |
| Manajemen Kategori | Ya | Hanya melihat daftar |
| Manajemen Buku | Ya | Ya |
| Manajemen Anggota | Ya | Ya |
| Manajemen Peminjaman | Ya | Ya |

Jika Petugas membuka halaman yang tidak berhak diakses melalui URL secara langsung, aplikasi mengembalikan HTTP 403 Forbidden. Menu dan tombol yang tidak berhak juga tidak ditampilkan pada halaman.

## Struktur Database dan Relasi

1. `users`
   - Memiliki kolom `role` dengan nilai `admin` atau `petugas`.
   - Satu user dapat mencatat banyak transaksi peminjaman (`hasMany` ke `borrowings`).

2. `categories`
   - Satu kategori memiliki banyak buku (`hasMany` ke `books`).

3. `books`
   - Setiap buku termasuk dalam satu kategori (`belongsTo` ke `categories`).
   - Satu buku dapat muncul pada banyak detail peminjaman (`hasMany` ke `borrowing_details`).

4. `members`
   - Satu anggota dapat memiliki banyak transaksi peminjaman (`hasMany` ke `borrowings`).

5. `borrowings`
   - Setiap transaksi dicatat oleh satu user/petugas (`belongsTo` ke `users`).
   - Setiap transaksi dimiliki oleh satu anggota (`belongsTo` ke `members`).
   - Satu transaksi memiliki banyak detail buku (`hasMany` ke `borrowing_details`).
   - Status transaksi: `borrowed` atau `returned`.

6. `borrowing_details`
   - Setiap detail termasuk dalam satu transaksi (`belongsTo` ke `borrowings`).
   - Setiap detail merujuk ke satu buku (`belongsTo` ke `books`).
   - Menyimpan jumlah eksemplar yang dipinjam pada kolom `quantity`.

## Kebutuhan Sistem

- PHP 8.3 atau lebih baru
- Composer
- Ekstensi PHP `pdo_sqlite` dan `sqlite3`

## Cara Instalasi dan Menjalankan

1. Clone repository, lalu masuk ke direktori proyek.

2. Instal dependency PHP:

   ```bash
   composer install
   ```

3. Salin file environment:

   Windows PowerShell:

   ```powershell
   Copy-Item .env.example .env
   ```

   Linux/macOS:

   ```bash
   cp .env.example .env
   ```

4. Buat application key:

   ```bash
   php artisan key:generate
   ```

5. Pastikan file database SQLite tersedia:

   Windows PowerShell:

   ```powershell
   New-Item database/database.sqlite -ItemType File -Force
   ```

   Linux/macOS:

   ```bash
   touch database/database.sqlite
   ```

6. Jalankan migrasi dan seeder:

   ```bash
   php artisan migrate:fresh --seed
   ```

7. Jalankan server lokal:

   ```bash
   php artisan serve
   ```

8. Buka `http://127.0.0.1:8000` di browser.

Konfigurasi database pada `.env` menggunakan SQLite:

```env
DB_CONNECTION=sqlite
```

Timezone aplikasi diset ke `Asia/Jakarta` pada `config/app.php`.

## Akun Demo

| Role | Email | Password |
| --- | --- | --- |
| Admin | admin@perpustakaan.test | password |
| Petugas | petugas@perpustakaan.test | password |

## Menjalankan Pengujian

```bash
php artisan test
```

Pengujian mencakup autentikasi, pembatasan akses role, CRUD user, kategori, buku, anggota, transaksi peminjaman multi-buku, validasi stok, pengembalian buku, pencegahan pengembalian ganda, dan statistik dashboard.

## Struktur Proyek

- `routes/web.php` — definisi route dan middleware.
- `app/Http/Controllers` — controller untuk autentikasi, dashboard, user, kategori, buku, anggota, dan peminjaman.
- `app/Http/Middleware/RoleMiddleware.php` — pembatasan akses berdasarkan role.
- `app/Models` — model Eloquent beserta relasi.
- `database/migrations` — struktur tabel database.
- `database/seeders/DatabaseSeeder.php` — data awal untuk demo.
- `resources/views` — tampilan Blade.
- `tests/Feature/LibraryAppTest.php` — pengujian fitur aplikasi.
