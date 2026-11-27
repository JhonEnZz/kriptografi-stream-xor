# Implementasi Kriptografi Simetris Stream Cipher XOR pada Aplikasi CRUD (PHP & MySQL)

Aplikasi web sederhana untuk simulasi pengelolaan data kredensial/password dengan menerapkan algoritma kriptografi simetris **Stream Cipher XOR** dan encoding **Base64** pada database MySQL.

---

## 1. Konsep & Teori Kriptografi

### A. Kriptografi Simetris
Kriptografi simetris (*symmetric-key cryptography*) adalah metode enkripsi di mana pengirim dan penerima menggunakan **satu kunci rahasia yang sama** untuk melakukan proses enkripsi (mengunci data) maupun dekripsi (membuka data).

Pada aplikasi ini, kunci simetris yang ditentukan adalah:
```text
Kunci Master: VaultKey#2026
```

### B. Algoritma Stream Cipher XOR
Operasi logika XOR (*Exclusive OR*, disimbolkan $\oplus$) bekerja pada level bit dengan aturan:
* `0 ⊕ 0 = 0`
* `1 ⊕ 1 = 0`
* `1 ⊕ 0 = 1`
* `0 ⊕ 1 = 1`

Keunggulan matematis operasi XOR adalah sifat **involusi (pembalikan)**:
$$\text{Ciphertext} = \text{Plaintext} \oplus \text{Key}$$
$$\text{Plaintext} = \text{Ciphertext} \oplus \text{Key}$$

Jika sebuah data di-XOR dengan sebuah kunci, lalu hasilnya di-XOR kembali dengan kunci yang sama, maka hasilnya akan kembali persis menjadi data semula tanpa kehilangan bit apapun.

---

### C. Simulasi Perhitungan Manual (Bitwise XOR)

Sebagai contoh pembuktian matematis, kita ambil 1 karakter plaintext `'P'` dan 1 karakter kunci `'V'`:

#### 1. Proses Enkripsi
* Karakter Plaintext: `'P'` $\rightarrow$ ASCII: `80` $\rightarrow$ Biner (8-bit): `01010000`
* Karakter Kunci: `'V'` $\rightarrow$ ASCII: `86` $\rightarrow$ Biner (8-bit): `01010110`

Operasi bitwise XOR:
```text
  0 1 0 1 0 0 0 0   (Biner 'P' - 80)
  0 1 0 1 0 1 1 0   (Biner 'V' - 86)
----------------- ⊕
  0 0 0 0 0 1 1 0   (Hasil Biner XOR = 6 desimal / 0x06 hex)
```
Hasil byte biner berdesimal `6`.

#### 2. Proses Dekripsi (Pembalikan)
* Byte Ciphertext: desimal `6` $\rightarrow$ Biner: `00000110`
* Karakter Kunci: `'V'` $\rightarrow$ ASCII `86` $\rightarrow$ Biner: `01010110`

Operasi bitwise XOR kembali:
```text
  0 0 0 0 0 1 1 0   (Biner Ciphertext - 6)
  0 1 0 1 0 1 1 0   (Biner 'V' - 86)
----------------- ⊕
  0 1 0 1 0 0 0 0   (Hasil Biner = 80 desimal)
```
Desimal `80` dikonversi ke karakter ASCII menghasilkan kembali karakter **`'P'`** secara utuh dan presisi.

---

### D. Peran Base64 Encoding
Hasil operasi XOR pada karakter teks menghasilkan byte biner mentah. Sebagian nilai biner tersebut tergolong karakter non-cetak (*non-printable characters* atau karakter kontrol seperti `NULL`, `Escape`, `Line Feed`) atau karakter tanda petik (`'`, `"`, `\`) yang berisiko merusak sintaks query SQL saat disimpan ke database.

Oleh karena itu, sebelum disimpan ke MySQL:
1. **Saat Enkripsi**: Teks asli $\rightarrow$ XOR dengan Kunci $\rightarrow$ **Base64 Encode** $\rightarrow$ Disimpan ke kolom database.
2. **Saat Dekripsi**: Ciphertext Base64 dari MySQL $\rightarrow$ **Base64 Decode** $\rightarrow$ XOR dengan Kunci $\rightarrow$ Teks asli kembali.

---

## 2. Alur Kerja Aplikasi (CRUD & Kriptografi)

```text
[Form Input Tambah Data] 
       ↓ (Plaintext)
[Fungsi xor_encrypt()] ──(XOR + Base64)──> [Simpan ke Database MySQL]
                                                    ↓
[Form Edit Data] <──(Base64 Decode + XOR)── [Baca dari Database MySQL]
       ↓ (Tampil di Dashboard)
[Verifikasi / Bedah Analisis XOR]
```

1. **Create (Tambah Data)**:
   - Pengguna menginput nama layanan, akun, dan password asli (plaintext).
   - Sistem memproses password dengan fungsi `xor_encrypt()`.
   - Hasil yang masuk ke MySQL adalah string Base64 yang sudah tidak dapat dibaca langsung.
2. **Read (Tampil Data)**:
   - Dashboard menampilkan daftar akun, kolom password yang disamarkan (*masked*), serta kolom Ciphertext asli dari MySQL.
   - Terdapat fitur tombol intip password asli (hasil proses fungsi `xor_decrypt()`) dan modal analisis **"Bedah XOR"** untuk melihat detail perhitungan bitwise per karakter.
3. **Update (Ubah Data)**:
   - Saat halaman edit dibuka, sistem otomatis membaca ciphertext dari MySQL, mendekripsinya menjadi teks asli, lalu menampilkannya pada input form.
   - Pengguna dapat memperbarui nilai. Saat tombol simpan ditekan, sistem mengenkripsi ulang data sebelum memperbarui baris database.
4. **Delete (Hapus Data)**:
   - Menghapus rekaman kredensial dari tabel database berdasarkan ID dengan validasi *Prepared Statement*.

---

## 3. Struktur Berkas Proyek

| Nama File | Deskripsi / Fungsi |
| :--- | :--- |
| `koneksi.php` | Konfigurasi koneksi MySQL (host, port, user, pass) dan pendefinisian `$MASTER_KEY`. |
| `kripto.php` | Implementasi fungsi `xor_encrypt()` dan `xor_decrypt()` berbasis stream cipher. |
| `index.php` | Halaman utama: dashboard tabel data kredensial, perbandingan ciphertext, dan modal bedah XOR. |
| `tambah.php` | Halaman form input data kredensial baru. |
| `edit.php` | Halaman form edit data dengan auto-decrypt saat dibuka dan re-encrypt saat disimpan. |
| `hapus.php` | Skrip eksekusi penghapusan data berdasarkan ID. |
| `database.sql` | Skema tabel MySQL beserta data contoh siap pakai (*seed data*). |

---

## 4. Struktur Database MySQL

* **Nama Database**: `db_kripto_xor`
* **Nama Tabel**: `vault_credentials`

### Skema Kolom:
| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `INT AUTO_INCREMENT PRIMARY KEY` | ID unik data |
| `service_name` | `VARCHAR(100)` | Nama layanan/akun |
| `category` | `ENUM(...)` | Kategori (Web, VPS, Finansial, Token) |
| `username_email` | `VARCHAR(100)` | Akun / username |
| `secret_data` | `TEXT` | **Password terenkripsi (Ciphertext Base64)** |
| `notes` | `VARCHAR(255)` | Catatan opsional |
| `created_at` | `TIMESTAMP` | Waktu data dibuat |
| `updated_at` | `TIMESTAMP` | Waktu data terakhir diperbarui |

---

## 5. Panduan Menjalankan Aplikasi di Localhost

### Prasyarat:
* Web server lokal dengan dukungan PHP (>= 7.4 / 8.x) dan MySQL/MariaDB (misal: **UwAmp**, **XAMPP**, atau **Laragon**).

### Langkah-langkah:
1. **Persiapkan Folder Proyek**:
   - Salin folder proyek ke direktori web server:
     - UwAmp: `C:\UwAmp\www\IMPLEMENTASI KRIPTOGRAFI`
     - XAMPP: `C:\xampp\htdocs\IMPLEMENTASI KRIPTOGRAFI`
2. **Import Database**:
   - Buka phpMyAdmin di browser (`http://localhost/phpmyadmin` atau `http://localhost:8080/phpmyadmin`).
   - Buat database baru dengan nama `db_kripto_xor`.
   - Pilih tab **Import**, pilih file `database.sql`, lalu klik tombol **Import / Go**.
3. **Cek Konfigurasi Koneksi Database**:
   - Buka file `koneksi.php`. Sesuaikan port, username, dan password MySQL bila menggunakan konfigurasi khusus (default UwAmp: port `3307`, user `root`, pass `root`; default XAMPP: port `3306`, user `root`, pass kosong).
4. **Jalankan Aplikasi**:
   - Buka browser dan akses alamat:
     ```text
     http://localhost/IMPLEMENTASI%20KRIPTOGRAFI/
     ```
     *(Sesuaikan port jika web server menggunakan port selain 80, misalnya `http://localhost:8080/IMPLEMENTASI%20KRIPTOGRAFI/`)*.
