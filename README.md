# TUGAS SESI 6 - IMPLEMENTASI KRIPTOGRAFI STREAM XOR

Aplikasi CRUD (Create, Read, Update, Delete) sederhana berbasis web menggunakan PHP dan MySQL dengan penerapan algoritma kriptografi simetris **Stream XOR**.

---

## 1. Konsep Kriptografi
* **Kriptografi Simetris**: Menggunakan satu kunci rahasia yang sama untuk proses enkripsi dan dekripsi. Kunci yang digunakan pada program ini adalah `VaultKey#2026`.
* **Stream XOR**: Teks diproses karakter per karakter. Setiap byte teks dioperasikan dengan byte kunci menggunakan bitwise XOR (`^`). Karena sifat pembalikannya `(A ^ K) ^ K = A`, data sandi yang di-XOR kembali dengan kunci yang sama akan kembali menjadi teks asli.
* **Base64 Encoding**: Hasil operasi XOR berupa karakter biner diubah ke Base64 agar aman disimpan ke kolom teks database MySQL tanpa merusak format query SQL.

---

## 2. Struktur File
* `koneksi.php` - Konfigurasi database MySQL dan penentuan master key.
* `kripto.php` - Fungsi enkripsi dan dekripsi Stream XOR.
* `index.php` - Halaman utama menampilkan tabel data dan perbandingan hasil dekripsi dengan ciphertext di database.
* `tambah.php` - Form tambah data baru (otomatis terenkripsi sebelum disimpan).
* `edit.php` - Form edit data (dekripsi otomatis ke form dan enkripsi ulang saat disimpan).
* `hapus.php` - Proses hapus data berdasarkan ID.
* `database.sql` - Dump database MySQL.

---

## 3. Database
* Nama Database: `db_kripto_xor`
* Nama Tabel: `vault_credentials`

Struktur kolom:
* `id` (int, primary key, auto increment)
* `service_name` (varchar 100) - Nama layanan / akun
* `category` (enum) - Kategori data
* `username_email` (varchar 100) - Akun / username
* `secret_data` (text) - Password / data rahasia terenkripsi (Base64)
* `notes` (varchar 255) - Catatan tambahan
* `created_at` (timestamp) - Waktu dibuat
* `updated_at` (timestamp) - Waktu diupdate

---

## 4. Cara Menjalankan Aplikasi
1. Nyalakan web server lokal (UwAmp atau XAMPP). Pastikan Apache dan MySQL aktif.
2. Buka phpMyAdmin di browser (`http://localhost/phpmyadmin`).
3. Buat database baru bernama `db_kripto_xor`, lalu import file `database.sql`.
4. Buka aplikasi di browser:
   ```
   http://localhost/IMPLEMENTASI%20KRIPTOGRAFI/
   ```

---

## 5. Upload ke Git (GitHub / GitLab)
Jalankan perintah berikut di terminal / command prompt pada folder proyek:

```bash
git init
git add .
git commit -m "Tugas Sesi 6 - Implementasi Kriptografi Stream XOR MySQL"
git branch -M main
git remote add origin https://github.com/JhonEnZz/kriptografi-stream-xor.git
git push -u origin main
```
