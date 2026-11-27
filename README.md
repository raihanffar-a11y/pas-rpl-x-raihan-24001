# PAS Praktik RPL - Kelas X (Paket 2)

- Nama : Raihan
- NIS : 24001
- Kelas : X RPL

## Judul Proyek
Database dan Halaman Daftar Tiket Kereta Api

## Fungsi Proyek
Menampilkan data tiket beserta nama kereta dari database `db_kereta_x`.

## Cara Menjalankan
1. Salin folder proyek ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL di XAMPP Control Panel.
3. Impor database (lihat bagian berikut).
4. Buka `http://localhost/PAS_RPL_X_Raihan_24001/` di browser.

## Cara Mengimpor Database
1. Buka `http://localhost/phpmyadmin`.
2. Pilih menu **Import**, lalu pilih file `database.sql`.
3. Klik **Import** (atau **Go**). Database `db_kereta_x` akan terbentuk.

## Penjelasan Singkat
- **Relasi:** satu kereta dapat memiliki banyak tiket (one to many). Kolom `tiket.id_kereta` (FK) merujuk ke `kereta.id_kereta` (PK).
- **Urutan pembuatan:** tabel induk `kereta` dibuat dan diisi lebih dahulu, baru tabel anak `tiket`, karena FK membutuhkan data induk yang sudah ada.
- **Fungsi JOIN:** menggabungkan `tiket` dan `kereta` berdasarkan `id_kereta` sehingga halaman menampilkan nama kereta, bukan angka ID.
