# Buku Tamu Kampus

## Identitas
- Nama: Shabira Vikha Setyanto
- NIM: A12.2025.07420
- Mata kuliah: Pemrograman Web Dasar (PjBL 1, Minggu 9–12)
- Tema: Buku Tamu

## Tujuan dan batas
Aplikasi menerima tiga input (nama, email, pesan) melalui form dengan metode POST,
memvalidasinya di server dengan PHP, lalu menampilkan respons sukses atau daftar kesalahan.

Batas aplikasi: data **tidak disimpan permanen** (tanpa database) dan **tidak mengirim email**.

## Cara menjalankan
- Kebutuhan: XAMPP (Apache), PHP 8.x dengan mbstring aktif
- Lingkungan uji: PHP 8.2.12, mbstring tersedia (dicek lewat `cek-lingkungan.php`)
- Folder: `C:\xampp\htdocs\pwebdasar\buku_tamu`
- Langkah:
  1. Jalankan XAMPP, lalu Start Apache.
  2. Buka `http://localhost/pwebdasar/buku_tamu/index.php`

## Daftar berkas
| Berkas | Fungsi |
|---|---|
| `index.php` | Form buku tamu (nama, email, pesan) |
| `style.css` | Tampilan form dan respons |
| `proses.php` | Penerima POST, validasi server, respons sukses/gagal |
| `latihan.php` | Latihan variabel, echo, dan if (minggu 10) |
| `cek-lingkungan.php` | Alat bantu cek versi PHP dan mbstring |
| `README.md` | Dokumentasi proyek |

## Aturan input (diperiksa di server setelah `trim`)
| Kolom | Aturan |
|---|---|
| Nama | Wajib diisi, maksimal 80 karakter |
| Email | Format valid (`FILTER_VALIDATE_EMAIL`), maksimal 120 karakter |
| Pesan | Wajib diisi, maksimal 500 karakter |

Jika ada aturan yang gagal, server mengirim status **422** dan menampilkan daftar kesalahan.
Permintaan selain POST ditolak dengan status **405**. Semua output memakai `htmlspecialchars`.

## Hasil uji aktual (Minggu 12)
Uji server dilakukan dengan `novalidate` sementara pada form, dan `maxlength` dilepas sementara
untuk uji batas. Data batas dibuat dengan alat bantu `data-uji.php` (tidak termasuk luaran).

| ID | Input / tindakan | Harapan | Hasil aktual | Status |
|---|---|---|---|---|
| Gabungan | Nama 3 spasi; `rani@`; Halo | 2 kesalahan, 422 | Tampil "Nama wajib diisi…" dan "Email belum valid…"; Network 422 | Lulus |
| W12-01 | Rani; rani@example.com; Halo Kampus | Sukses, 200 | "Data berhasil diterima", tiga nilai sesuai; Network 200 | Lulus |
| W12-02 | Nama 3 spasi; lainnya valid | Nama ditolak, 422 | Hanya "Nama wajib diisi, maksimal 80 karakter."; Network 422 | Lulus |
| W12-03 | Email `rani@`; lainnya valid | Email ditolak, 422 | Hanya "Email belum valid atau terlalu panjang."; Network 422 | Lulus |
| W12-04 | Pesan spasi saja; lainnya valid | Pesan ditolak, 422 | Hanya "Pesan wajib diisi, maksimal 500 karakter."; Network 422 | Lulus |
| W12-05a | Nama 80 huruf A | Lolos | "Data berhasil diterima", nama 80 huruf A tampil | Lulus |
| W12-05b | Nama 81 huruf A | Ditolak | "Nama wajib diisi, maksimal 80 karakter." | Lulus |
| W12-06a | Pesan 500 huruf A | Lolos | "Data berhasil diterima", pesan 500 huruf A tampil | Lulus |
| W12-06b | Pesan 501 huruf A | Ditolak | "Pesan wajib diisi, maksimal 500 karakter." | Lulus |
| W12-07a | Email 120 karakter (60 a + @ + 55 b + .com) | Lolos | "Data berhasil diterima", email tampil | Lulus |
| W12-07b | Email 121 karakter (56 b) | Ditolak | "Email belum valid atau terlalu panjang." | Lulus |
| W12-08 | Pesan `<b>Halo</b>` | Tag tampil literal | Tampil sebagai teks `<b>Halo</b>`, tidak tebal; Network 200 | Lulus |
| W12-09 | Buka `proses.php` dari address bar (GET) | Ditolak, 405 | Tampil "Gunakan form untuk mengirim data." | Lulus |
| Pemulihan | Hapus `novalidate`, pulihkan `maxlength`; kirim nama kosong lalu data normal | Browser menahan; data normal sukses | Browser menampilkan "Harap isi bidang ini."; data normal "Data berhasil diterima" | Lulus |

## Perbaikan
- **Gejala:** pada percobaan pertama W12-06a, respons sukses menampilkan kalimat instruksi, bukan 500 huruf A.
- **Penyebab:** data uji salah. Yang ditempel ke kolom pesan adalah teks instruksi, bukan baris "Pesan 500" dari `data-uji.php`.
- **Perbaikan:** baris "Pesan 500" disalin utuh (klik tiga kali) dari `data-uji.php`.
- **Uji ulang:** 500 huruf A diterima, 501 huruf A ditolak dengan pesan kesalahan pesan.

## Luaran akhir
- Tautan repository: https://github.com/shabiravikha/buku_tamu