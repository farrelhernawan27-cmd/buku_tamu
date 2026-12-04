# Buku Tamu Kampus

## Identitas

- Nama: Farrel Hernawan
- NIM: A12.2025.07397
- Program studi: Sistem Informasi, Universitas Dian Nuswantoro
- Mata kuliah: Pemrograman Web Dasar
- Lingkup: praktikum minggu 9–12, PjBL Buku Tamu

## Tujuan dan batas

Menerima nama, email, dan pesan melalui POST; merapikan spasi tepi; memvalidasi di server; lalu menampilkan respons. Data tidak disimpan permanen dan email tidak dikirim. MySQL tidak diperlukan.

## Cara menjalankan di XAMPP

1. Ekstrak ZIP ini. Salin folder `buku-tamu` yang berada langsung di akar paket ke `C:\xampp\htdocs\`.
2. Buka XAMPP Control Panel dan mulai Apache.
3. Buka `http://localhost/buku-tamu/cek-lingkungan.php`; pastikan PHP 8.x dan `mbstring: tersedia`.
4. Buka `http://localhost/buku-tamu/index.php`.
5. Isi Rani, rani@example.com, dan Halo kampus, lalu klik Kirim.

Jika Apache memakai port 8080, gunakan `http://localhost:8080/buku-tamu/index.php`. Jangan membuka dengan `file:///` atau VS Code Live Server karena kode PHP memerlukan interpreter. GitHub Pages tidak menjalankan PHP.

Jika mbstring belum tersedia: buka php.ini melalui menu Config PHP di XAMPP, aktifkan `extension=mbstring` dengan menghapus titik koma awal bila ada, simpan, lalu mulai ulang Apache. Sesuaikan file konfigurasi PHP yang benar; cek kembali melalui cek-lingkungan.php.

Alternatif tanpa Apache: buka terminal pada folder ini lalu jalankan `C:\xampp\php\php.exe -S 127.0.0.1:8000` dan buka `http://127.0.0.1:8000/index.php`. Hentikan dengan Ctrl+C.

## Daftar berkas

| Berkas | Fungsi |
| --- | --- |
| index.php | Form berlabel, required, maxlength, action dan method |
| style.css | CSS dari modul, termasuk fokus keyboard dan layar sempit |
| latihan.php | Latihan variabel, echo, if/else minggu 10 |
| proses.php | Pemeriksaan metode, pembacaan POST, bentuk, trim, validasi, respons |
| cek-lingkungan.php | Memeriksa PHP dan mbstring secara lokal |
| data-uji.php | Membuat nama, email, dan pesan pada batas panjang |
| bukti/ | Hasil pemeriksaan yang benar-benar dijalankan saat paket dibuat |

## Aturan input setelah trim

| Kolom | Aturan |
| --- | --- |
| Nama | Wajib dan maksimal 80 karakter |
| Email | Harus lolos FILTER_VALIDATE_EMAIL dan maksimal 120 karakter |
| Pesan | Wajib dan maksimal 500 karakter |

Semua input harus berupa string. Panjang dihitung dengan `mb_strlen(..., "UTF-8")`. Output pengguna diencode memakai `htmlspecialchars(..., ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8")`. `.pesan` mempertahankan baris baru.

## Alur dan status HTTP

`index.php → POST proses.php → pemeriksaan bentuk → trim → validasi → respons`

| Kondisi | Status |
| --- | --- |
| Data valid | 200 |
| Input berbentuk array | 400 |
| Metode selain POST | 405 dan header Allow: POST |
| Isi tidak memenuhi aturan | 422 dan daftar kesalahan |
| mbstring belum aktif | 500 dan petunjuk mengaktifkan ekstensi |

## Hasil uji aktual

Lihat `bukti/HASIL_UJI.md`. Hasil di sana membedakan pengujian PHP CGI langsung dan pengamatan browser. Itu bukan klaim bahwa semua percobaan sudah dilakukan sendiri oleh mahasiswa di kelas. Jalankan ulang di XAMPP milikmu dan tambahkan bukti sendiri.

Uji server perlu melewati pemeriksaan browser. Sesuai modul, pada salinan cadangan tambahkan `novalidate` sementara pada form dan lepaskan `maxlength` pada kolom yang diuji. Setelah selesai, pulihkan semua atribut sebelum commit. Versi akhir dalam paket tetap memakai required dan maxlength tanpa novalidate.

## Jejak belajar dan perbaikan

- Minggu 9: form dan CSS; pengiriman normal belum ditargetkan.
- Minggu 10: latihan PHP dan penerima sementara; data belum dibaca.
- Minggu 11: POST, bentuk string, trim, dan encoding; contoh satu kolom disediakan terpisah.
- Minggu 12: validasi panjang/format, daftar errors, status 422, pengujian normal/gagal/batas.

Salinan setiap tahap ada pada folder `tahapan` di paket. Salinan tersebut merupakan keadaan kode tiap tahap, bukan riwayat commit lama. Catat kendala dan refleksi pribadi sesuai pengalamanmu, tanpa menyalin pengalaman yang tidak terjadi.

## Repository dan demonstrasi

- Tautan repository: **belum diisi — tambahkan URL repository GitHub milik sendiri**.
- Tautan video: **belum diisi — rekam dan tambahkan URL video maksimal 3 menit**.

Panduan Git dan naskah demo ada pada akar paket. Riwayat Git dan video tidak dibuat sebagai bukti seolah-olah mahasiswa telah mengerjakannya sendiri.

## Acuan

Modul Praktikum PWD Minggu 9–12, edisi revisi kontekstual November 2026, Lalang Erawan, UDINUS; khususnya halaman 9–10, 14, 23–24, dan 28–34. Batas serta pesan validasi mengikuti modul. Tambahan kecil pada kode akhir adalah pesan penjelasan jika ekstensi mbstring belum aktif.
