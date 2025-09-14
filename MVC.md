# Arsitektur MVC (Model-View-Controller)

![1757847975582](image/CRUD/1757847975582.png)

Aplikasi ini menggunakan pola arsitektur **Model-View-Controller (MVC)**, yang merupakan fondasi utama dari CodeIgniter 3. Pola ini memisahkan logika aplikasi menjadi tiga komponen utama untuk memudahkan pengembangan dan pemeliharaan.

## 1. Model (`Produk_model.php`)

Model adalah bagian yang bertanggung jawab untuk berinteraksi dengan database. File `Produk_model.php` berfungsi sebagai "penghubung" antara aplikasi dan tabel `produk`.

* `class Produk_model extends CI_Model`: Kode ini mendeklarasikan sebuah kelas bernama `Produk_model` yang mewarisi (extends) kelas dasar `CI_Model` dari CodeIgniter. Dengan ini, kelas `Produk_model` dapat menggunakan fitur-fitur database bawaan CodeIgniter.
* **Fungsi CRUD:**
  * `get_all_produk()`: Mengambil semua data dari tabel `produk` menggunakan `->db->get('produk')`. Method `->result()` mengubah hasil query menjadi array objek, yang siap digunakan oleh Controller.
  * `insert_produk($data)`: Menambahkan baris baru ke tabel `produk` dengan data yang diberikan dalam bentuk array.
  * `get_produk_by_id($id)`: Mengambil satu baris data dari tabel `produk` berdasarkan `id` yang spesifik. `->row()` mengubah hasil menjadi satu objek tunggal.
  * `update_produk($id, $data)`: Memperbarui data yang sudah ada. `->db->where('id', $id)` menentukan baris mana yang akan diperbarui, dan `->db->update('produk', $data)` menjalankan pembaruan.
  * `delete_produk($id)`: Menghapus baris data berdasarkan `id` yang ditentukan.

## 2. Controller (`Produk.php`)

Controller adalah "otak" dari aplikasi. Ia menerima permintaan dari pengguna, memprosesnya dengan bantuan Model, dan menampilkan hasilnya melalui View.

* `class Produk extends CI_Controller`: Kelas `Produk` mewarisi `CI_Controller`, memberikannya akses ke fungsi-fungsi sistem, termasuk `load` untuk memuat helper, library, model, dan view.
* `__construct()`: Ini adalah **konstruktor**. Di sini, kita memuat `Produk_model` (`$this->load->model('Produk_model')`) dan helper `url` (`$this->load->helper('url')`) agar dapat digunakan di seluruh method di dalam kelas ini.
* **Fungsi CRUD:**
  * `index()`: Ini adalah method default. Ia memanggil `get_all_produk()` dari Model, menyimpan hasilnya ke dalam variabel `$data`, lalu memuat view (`produk_list`) untuk menampilkan data.
  * `tambah()`: Bertanggung jawab untuk menampilkan form penambahan produk baru. Ia hanya memuat view `produk_tambah` tanpa perlu berinteraksi dengan Model.
  * `simpan()`: Ini adalah method yang dipanggil saat formulir `tambah` disubmit. Ia mengambil data yang dikirim melalui `POST` (`$this->input->post()`) dan meneruskannya ke Model melalui `insert_produk()`. Setelah data disimpan, ia mengarahkan ulang (`redirect()`) pengguna kembali ke halaman daftar produk.
  * `edit($id)` dan `update($id)`: Pasangan method ini bekerja sama. `edit()` mengambil data produk berdasarkan `id` dan memuat form `produk_edit` dengan data tersebut. `update()` menerima data yang diubah dan memanggil method `update_produk()` pada Model.
  * `hapus($id)`: Menerima `id` dari URL dan memanggil `delete_produk()` pada Model untuk menghapus data. Setelah itu, ia mengarahkan pengguna kembali ke halaman utama.

## 3. View (`produk_list.php`, `produk_tambah.php`, `produk_edit.php`)

View adalah lapisan presentasi. Ini adalah kode HTML dan PHP yang menghasilkan antarmuka pengguna. Di sini, tidak ada logika bisnis, hanya kode untuk menampilkan data yang diberikan oleh Controller.

* **`produk_list.php`**: Berisi kode untuk membuat tabel HTML. Loop `foreach` digunakan untuk mengiterasi data `$produk` yang dikirim dari Controller dan menampilkannya dalam baris-baris tabel.
* **`produk_tambah.php`** dan **`produk_edit.php`**: Berisi kode untuk formulir HTML. Perbedaan utamanya adalah `produk_edit.php` memiliki nilai `value` yang sudah diisi dari data yang diambil oleh Controller.

Dengan memisahkan fungsionalitas ini, Anda telah berhasil membangun aplikasi dengan struktur yang terorganisir. Saat Anda ingin mengubah tampilan, Anda hanya perlu mengedit View. Ketika Anda perlu mengganti database, Anda hanya perlu memodifikasi Model. Ketika Anda perlu mengubah alur aplikasi, Anda hanya perlu menyesuaikan Controller. Inilah inti dari keunggulan arsitektur MVC.
