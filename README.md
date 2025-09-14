# Aplikasi CRUD Produk CodeIgniter 3

Sebuah aplikasi web sederhana yang dibuat dengan framework CodeIgniter 3 untuk mengelola data produk (CRUD: Create, Read, Update, Delete).

## Tampilan Aplikasi

- Tampilan Aplikasi (menu daftar produk)

![1757847682808](image/README/1757847682808.png)

- Tampilan Aplikasi (menu tambah produk baru)

![1757847728435](image/README/1757847728435.png)

- Database PHPMyAdmin web console

![1757847658502](image/README/1757847658502.png)

## Fitur

- **Daftar Produk:** Menampilkan semua data produk dalam tabel.
- **Tambah Produk:** Formulir untuk memasukkan data produk baru.
- **Edit Produk:** Mengubah data produk yang sudah ada.
- **Hapus Produk:** Menghapus data produk dari database.
- **Layout:** Menggunakan Bootstrap untuk tampilan yang lebih modern.

## Persyaratan

Pastikan lingkungan Anda memenuhi persyaratan berikut:

- **PHP:** Versi 7.x
- **Web Server:** Apache
- **Database:** MySQL/MariaDB
- **XAMPP:** Direkomendasikan untuk instalasi yang mudah.

## Cara Instalasi

1. **Clone Repositori:**

    ```bash
    git clone https://github.com/bostang/crud-produk.git
    ```

2. **Letakkan Proyek di `htdocs`:**
    Pindahkan folder proyek ke dalam direktori `htdocs` XAMPP Anda (`C:\xampp\htdocs\`). Ubah nama foldernya jika perlu (contoh: `crud-produk`).
3. **Konfigurasi Database:**
    - Akses `http://localhost/phpmyadmin/`
    - Buat database baru di phpMyAdmin dengan nama `db_produk`.
    - Impor struktur tabel dari file `db_produk.sql` (jika ada, atau buat secara manual seperti yang sudah dijelaskan).
    - Buka file `application/config/database.php` dan sesuaikan kredensial database Anda.
4. **Akses Aplikasi:**
    Buka browser Anda dan kunjungi:

    ```url
    http://localhost/crud-produk/
    ```

## Dokumentasi

Penjelasan teknis tentang aplikasi ini (model arsitektur MVC) dapat dibaca pada `MVC.md`
