# SPKRT – Konversi Satuan Komoditas

Website untuk mengonversi satuan lokal komoditas (ikat, ekor, bungkus, dst.) ke satuan standar (gram/ml).

## Fitur

**Halaman Konversi** (`/`, tanpa login, siapa pun bisa mengakses)

- **Input**
  1. Komoditas: dropdown yang bisa dicari (ketik nama), lengkap dengan foto kecil
  2. Volume: angka, boleh desimal
  3. Satuan lokal: dropdown, isinya menyesuaikan komoditas yang dipilih
  4. Tombol **Konfirmasi & Hitung**
- **Output**: foto komoditas, berat dalam satuan standar, dan rinciannya
- Rumus: **berat satuan standar = volume × berat per satuan lokal** (gram)

**Admin** (`/admin`, wajib login)

- Kelola komoditas: tambah, ubah, atau hapus komoditas, satuan lokal beserta beratnya, foto, dan status aktif/nonaktif

Halaman konversi hanya menghitung dan menampilkan hasil; konversi tidak disimpan.

## Data

- Sumber komoditas: `data/Konversi Komoditas.xlsx` (sheet **master**), sudah dikonversi ke
  `database/seeders/data/komoditas.php`, dengan 77 komoditas dan 100 satuan lokal.
- Foto: dari `data/FOTO KOMODITAS EDIT…zip`, diperkecil ke WebP 640px di `public/images/komoditas/`.
  Foto dari folder `foto edit`, yang sudah diberi label satuan, dipakai bila tersedia.
- *Terasi cup* belum memiliki foto. Foto bisa ditambahkan lewat menu Komoditas.

## Menjalankan

Kebutuhan: PHP 8.2+, Composer, Node.js. Basis data default memakai SQLite (`database/database.sqlite`).

```bash
composer install
npm install
npm run build
cp .env.example .env        # lewati jika .env sudah ada
php artisan key:generate    # lewati jika APP_KEY sudah terisi
php artisan migrate --seed
php artisan serve
```

Buka http://localhost:8000. Lewat XAMPP Apache, alamatnya http://localhost/SPKRT/public.

**Akun admin awal** (ganti nilainya di `.env` sebelum menjalankan `db:seed`):

```
ADMIN_EMAIL=admin@spkrt.local
ADMIN_PASSWORD=admin12345
```

### Memakai MySQL (XAMPP)

1. Jalankan MySQL di XAMPP, lalu buat database `spkrt`.
2. Ubah `.env`:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=spkrt
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. `php artisan migrate --seed`

### Memperbarui data dari Excel

Ubah `database/seeders/data/komoditas.php`, lalu jalankan `php artisan db:seed --class=KomoditasSeeder`.
Seeder bersifat *update or create*, sehingga data yang sudah ada diperbarui, bukan diduplikasi.

## Struktur penting

| Berkas | Fungsi |
|---|---|
| `routes/web.php` | Rute publik dan admin |
| `app/Http/Controllers/KonversiController.php` | Halaman konversi dan perhitungan |
| `app/Http/Controllers/Admin/*` | Kelola komoditas |
| `resources/js/konversi.js` | Dropdown pencarian komoditas dan tampilan hasil |
| `resources/views/` | Tampilan (Blade + Tailwind) |
| `database/migrations/2026_12_17_000001_create_komoditas_table.php` | Tabel `komoditas`, `satuan_lokal` |
