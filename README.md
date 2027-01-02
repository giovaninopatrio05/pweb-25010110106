# Tugas 4 Pemrograman Web: Toko Produk

- Nama : Gio Vani Nopatrio
- NIM : 25010110106
- Kelas : B Ilkom
- Toko : Toko Makanan

## Cara Menjalankan
1. Clone repo ini ke folder htdocs XAMPP.
2. Buat database `pweb_tugas`, lalu impor `database/pweb_tugas.sql`.
3. Buka http://localhost/pweb-25010110106/
4. Login: admin@pweb.test / admin123

## Struktur Tabel
Satu kategori punya banyak produk (1 : N). Kolom `produk.kategori_id` adalah foreign key ke `kategori.kategori_id`.

### kategori
| Kolom | Tipe |
|---|---|
| kategori_id | INT, primary key, auto increment |
| kategori_name | VARCHAR(50), unik |
| kategori_keterangan | VARCHAR(255), boleh kosong |
| created_at | TIMESTAMP |

### produk
| Kolom | Tipe |
|---|---|
| produk_id | INT, primary key, auto increment |
| kategori_id | INT, foreign key |
| produk_kode | VARCHAR(10), unik |
| produk_name | VARCHAR(100) |
| produk_harga | INT UNSIGNED |
| produk_stok | INT UNSIGNED |
| produk_kondisi | ENUM('baru','bekas') |
| produk_deskripsi | TEXT, boleh kosong |
| produk_gambar | VARCHAR(100), boleh kosong |
| produk_status | TINYINT(1) |
| created_at | TIMESTAMP |

## Tangkapan Layar
![Login](docs/1-login.png)
![Kategori](docs/2-kategori.png)
![Produk](docs/3-produk.png)
![Form produk](docs/4-form.png)
![Detail produk](docs/5-detail.png)
![Konfirmasi hapus](docs/6-hapus.png)

## Tabel Uji Fungsi
## Tabel Uji Fungsi
| No | Skenario | Hasil yang diharapkan | Hasil |
|---|---|---|---|
| 1 | Login dengan password salah | Muncul "Email atau password salah." | Sesuai |
| 2 | Login dengan akun benar | Masuk ke halaman kategori | Sesuai |
| 3 | Buka /kategori setelah logout | Diarahkan ke login | Sesuai |
| 4 | Tambah kategori bernama kembar | Ditolak | Sesuai |
| 5 | Hapus kategori yang punya produk | Ditolak, jumlah produk disebut | Sesuai |
| 6 | Buka /kategori/delete/1 di address bar | Halaman 404 | Sesuai |
| 7 | Tambah produk dengan kode kembar | Ditolak | Sesuai |
| 8 | Pilih file PDF sebagai gambar | Ditolak | Sesuai |
| 9 | Tambah produk dengan harga 0 | Ditolak | Sesuai |
| 10 | Ubah produk tanpa memilih gambar | Gambar lama tetap dipakai | Sesuai |
| 11 | Hapus produk bergambar | Data dan file gambar terhapus | Sesuai |