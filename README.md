# Proyek Manajemen Produk

Ini adalah aplikasi web sederhana yang dibangun dengan PHP untuk mengelola data produk. Aplikasi ini memungkinkan pengguna untuk menambahkan produk baru ke dalam database dan melihat daftar produk yang sudah ada.

## Fitur

- **Tambah Produk**: Pengguna dapat menambahkan produk baru melalui form dengan mengisi informasi seperti nama, deskripsi, harga, stok, jenis, tipe, dan topping.
- **Lihat Produk**: Menampilkan semua produk yang tersimpan di database dalam bentuk tabel yang rapi.
- **Notifikasi**: Memberikan notifikasi ketika produk berhasil ditambahkan.

## Teknologi yang Digunakan

- **Backend**: PHP
- **Database**: MySQL
- **Frontend**: HTML, CSS, Bootstrap, Tailwind

## Struktur File

```
.
├── DatabaseProduk.php      # Class untuk operasi database
├── Form.php                # Class helper untuk membuat form HTML
├── HalamanProduk.php       # Halaman utama untuk menampilkan form dan tabel produk
├── index.php               # Halaman selamat datang
├── Produk.php              # Class utama untuk logika bisnis produk
├── README.md               # File ini
├── style.css               # File styling tambahan
├── config/
│   ├── .env_example        # Contoh file environment
│   ├── connect.php         # Skrip untuk koneksi ke database
│   └── load_env.php        # Fungsi untuk memuat variabel environment
└── database_example/
    └── tugas_2.sql         # Dump SQL untuk struktur dan data database
```

## Cara Menjalankan Proyek

1.  **Setup Database**:
    - Buat database baru di MySQL.
    - Impor file `database_example/tugas_2.sql` ke dalam database yang baru Anda buat.

2.  **Konfigurasi Environment**:
    - `config/.env_example` ubah namanya menjadi `.env`.
    - Buka file `.env` dan sesuaikan kredensial database (`DB_USER`, `DB_NAMA`, `DB_PASSWORD`) dengan konfigurasi lokal Anda.

3.  **Jalankan Server**:
    - Tempatkan folder proyek di dalam direktori `htdocs` pada web server Anda (misalnya XAMPP atau WAMP).
    - Buka browser dan akses `http://localhost/[nama-folder-proyek]/`.