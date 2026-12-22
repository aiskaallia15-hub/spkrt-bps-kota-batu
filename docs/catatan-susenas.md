# Catatan lanjutan: halaman Susenas (LK)

Status per 22 Desember 2026: **sedang dikerjakan, belum di-deploy.** Halaman Susenas di server
masih kosong. Kerjakan di branch `fitur-susenas`; gabungkan ke `main` hanya setelah selesai dan
dites, karena server membaca `main`.

## Progres

- [x] Struktur Excel dipelajari dan pembagian halaman disusun (lihat tabel di bawah).
- [x] `app/Support/Susenas/Sel.php`: bantuan alamat sel (A1, rentang, huruf <-> indeks).
- [x] `app/Support/Susenas/XlsxBaca.php`: baca nilai, rumus, warna isi, merge, dan dropdown
  dari template. Baru lolos cek sintaks.
- [x] `app/Support/Susenas/XlsxTulis.php`: isi sel, pasang rumus, hapus cache rumus, set
  `fullCalcOnLoad`. Baru lolos cek sintaks.
- [ ] `resources/susenas/halaman.php`: definisi halaman, sesuai tabel "Rencana pembagian halaman".
- [ ] Perintah artisan `susenas:template {file}` di `app/Console/Commands`: menghasilkan
  `resources/susenas/template.xlsx` (kosong) dan `resources/susenas/struktur.json`. Cek bahwa
  di hasilnya tidak tersisa nama responden contoh.
- [ ] Migrasi + model `SusenasRuta` (tabel `susenas_ruta`: id, nama_krt, nks, nus, data json,
  user_id nullable, timestamps).
- [ ] `Admin\SusenasController` + rute di grup `admin.susenas.*`, menggantikan
  `Route::view('susenas', ...)` di `routes/web.php`:
  - `index`: daftar rumah tangga + form tambah (nama KRT, NKS, NUS).
  - `store`: buat rumah tangga baru, isi nilai bawaan dropdown dari struktur, lalu buka halaman 1.
  - `edit {ruta} {halaman}`: tampilkan satu halaman isian.
  - `update {ruta} {halaman}`: simpan; terima koma desimal; tombol nomor halaman ikut menyimpan
    sebelum pindah.
  - `unduh {ruta}`: buat xlsx dari template + data dengan `XlsxTulis`.
  - `destroy`: hapus rumah tangga.
- [ ] Tampilan `resources/views/admin/susenas/`:
  - `index.blade.php`: daftar rumah tangga.
  - `isi.blade.php`: deret nomor halaman 1, 2, 3, … berbentuk bulatan yang bisa digeser; tabel
    isian dengan kolom label menempel di kiri dan judul kolom bergrup; peringatan bila ada
    perubahan yang belum disimpan.
  - Gaya tampilan mengikuti halaman Komoditas: header `layouts.admin`, banner `hero`, `btn-cta`.
- [ ] Halaman makanan jadi per ART hanya tampil sebanyak jumlah ART (`INPUT_AWAL!C5`, maks. 12).
- [ ] Tes fitur di `tests/Feature` (tambah, isi, simpan, unduh), lalu buka hasil unduhan di Excel
  dan cocokkan dengan file contoh.
- [ ] Deploy: merge ke `main`, lalu di server jalankan `git pull`, `composer install --no-dev`,
  `npm ci && npm run build`, `php artisan migrate --force`, `php artisan optimize`.

## Tujuan

Halaman admin **Susenas** dipakai untuk mengisi data LK Susenas (worksheet Susenas KOR + SERUTI)
lewat web, per rumah tangga. Isiannya dibagi ke beberapa halaman bernomor (1, 2, 3, …),
mengikuti tab di Excel. Hasilnya bisa **diunduh sebagai file Excel yang sama persis dengan
template aslinya**, sudah terisi.

## File template

- File contoh LK (.xlsx) dari pengguna disimpan di folder `data/`. File ini **tidak ada di repo**
  karena berisi data responden asli (repo ini publik). Salin manual ke laptop lain.
- Isinya: 28 sheet, hasil ekspor Google Sheets.
  - Sheet yang terlihat: `Menu (2)`, `RH`, `INPUT_AWAL`, `IV.1`, `IV.1_ART1` s.d. `IV.1_ART12`,
    `IV.2`, `IV.3`, `V`, `SERUTI IV.2`, `SERUTI V-VI`, `VI - VII`, `QC`.
  - Sheet yang disembunyikan: `KOMODITAS`, `NERACA`, `REKAP WARNING`, `KALORI`, `DROWDOWN`
    (sumber dropdown).
- Sel isian umumnya **putih** dan bukan rumus. Sel berwarna berisi label, rumus, atau warning.
  Dropdown memakai validasi data dari sheet `DROWDOWN` (named range `_56MKNN`, `_78MKNN`,
  `_2PILIHAN`, `_statrumah`, `_listrik`, `_masak`, dst.).

## Pendekatan teknis

1. **Bangun struktur sekali saja** dengan perintah artisan (rencana: `susenas:template`), dari
   file contoh:
   - Hasil pertama: `resources/susenas/template.xlsx`, yaitu template kosong. Semua sel isian
     dikosongkan, cache nilai rumus dihapus (supaya data contoh tidak ikut), dan sel judul nama,
     NKS, serta NUS dijadikan rumus ke `INPUT_AWAL`.
   - Hasil kedua: `resources/susenas/struktur.json`, yaitu daftar halaman, tabel, baris, kolom,
     dan sel isian beserta jenisnya (angka, teks, atau pilihan dengan opsinya).
   - Definisi halaman ditulis manual di `resources/susenas/halaman.php`: rentang baris dan kolom
     isian per tabel. Sel dianggap isian bila bukan rumus, tidak tertutup merge, dan putih atau
     punya dropdown.
2. **Data** disimpan di tabel `susenas_ruta` (nama KRT, NKS, NUS, kolom `data` JSON berbentuk
   `{ "IV.1": { "D6": 5.25, ... } }`).
3. **Unduh**: salin `template.xlsx`, isi sel langsung di XML-nya (`App\Support\Susenas\XlsxTulis`),
   lalu set `fullCalcOnLoad` agar Excel menghitung ulang semua rumus dan warning saat dibuka.
   Format, gambar, komentar, dan validasi tetap utuh.

Sudah ada (belum dites): `app/Support/Susenas/Sel.php`, `XlsxBaca.php`, `XlsxTulis.php`.

## Rencana pembagian halaman

Nomor komoditas di `IV.1`: komoditas ke-n ada di baris n+4.

| No | Halaman | Sheet | Baris | Kolom isian |
|---|---|---|---|---|
| 1 | Input Awal | INPUT_AWAL | Identitas H4–H6 (label F); nama ART H7–H10, H18–H20, H24, H28, H42–H44 (label G); rincian C4–C53 (label B) | H (teks), C |
| 2–7 | Blok IV.1 komoditas 1–34, 35–62, 63–88, 89–122, 123–155, 156–186 | IV.1 | 5–38, 39–66, 67–92, 93–126, 127–159, 160–190 | D, E, F, H, I, J, N, O |
| 8+ | Makanan jadi & rokok per ART (hanya sebanyak jumlah ART di INPUT_AWAL C5) | IV.1_ART1..12 | 4–42 | D, E, F, H, I, J, N, O |
| … | Blok IV.2 A. Perumahan | IV.2 | 4–36 | C, D, E, F, G |
| … | Blok IV.2 B. Aneka barang & jasa | IV.2 | 37–80 | C, D, E, F, G |
| … | Blok IV.2 C–F | IV.2 | 81–121 | C, D, E, F, G |
| … | Blok V | V | A: 6–12 (A,B,D,E) · B: 19–25 (A,B,C) · C: 32,35 (D,E) · D: 42–45 (E,F) · E: 52–57 (D,E,F,G) · F: 63–67 (C,D,E,F) · G: 73–80 (D,E) | |
| … | SERUTI IV.2 | SERUTI IV.2 | IV.2.A: 4–56 (C,D,E) · IV.2.B: 62–73 (C,D,E) | |
| … | SERUTI V–VI | SERUTI V-VI | 501: 7–12 (B,D,F) · 502: 19–24 (B,D,F,H) · 503: 32–35 (F,G) · 504: 42–45 (D,E,F,G) · 505: 51–57 (E,F,G,H) · aset 65–79 (F) · kewajiban 84–93 (F) | |
| … | Blok VII | VI - VII | 16–20 (D,F), 43 (D) | |

Kolom `G..N` di `SERUTI IV.2` adalah sisa salinan dan bukan isian. `IV.3`, `QC`, dan `RH` hanya
berisi rekap dan rumus, jadi tidak perlu halaman isian.

## Hal yang perlu diperhatikan di template

- `IV.1!C1/F1/I1`, `IV.1_ART1!C1/F1/I1`, `IV.2!C1/F1`, `SERUTI V-VI!C1`, dan `VI - VII!B1/D1/F1`
  berisi teks contoh atau rujukan yang salah. Jadikan rumus ke `INPUT_AWAL!H4/H5/H6`; untuk
  `IV.1_ART1!C1` ke `INPUT_AWAL!H7`.
- `IV.3!B4:B7` berisi nama contoh: ganti dengan rumus ke `INPUT_AWAL!H7`–`H10`.
- `VI - VII!B6, B8, D4, D6` berisi angka contoh di sel yang seharusnya rumus: kosongkan.
- Nilai bawaan dropdown (mis. Asal = 1, J = 5, Sumber = 1) ikut dipakai sebagai nilai awal,
  kecuali di INPUT_AWAL.

## Lingkungan

- PHP lokal (XAMPP) perlu ekstensi `zip`: buka `php.ini`, hapus `;` di depan `extension=zip`,
  lalu restart Apache. Di server ekstensi ini sudah aktif.
- Deploy mengikuti README (git pull, composer, npm build, migrate). Aplikasi di server membaca
  branch `main`.
