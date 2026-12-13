# REST API Perpustakaan — Pertemuan 10

Project latihan Web Service dan REST API menggunakan PHP, PDO, MySQL, API Key, Token Bearer, Postman, dan cURL.

## 1. Struktur folder

```text
REST_API_Pertemuan10/
├── config/
│   ├── Database.php
│   └── config.php
├── helpers/
│   ├── auth.php
│   └── response.php
├── postman/
│   └── REST_API_Pertemuan10.postman_collection.json
├── buku.php
├── login.php
├── database.sql
└── README.md
```

## 2. Cara menjalankan di XAMPP

1. Salin folder `REST_API_Pertemuan10` ke folder `htdocs`.
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buka phpMyAdmin, lalu import file `database.sql`.
4. Jika username/password MySQL berbeda, sesuaikan `config/Database.php`.
5. Endpoint dasar: `http://localhost/REST_API_Pertemuan10`.

## 3. Akun dan autentikasi

- Username demo: `admin`
- Password demo: `admin123`
- API Key: `abc123`
- GET buku menggunakan header `X-API-Key`.
- POST, PUT, dan DELETE menggunakan header `Authorization: Bearer TOKEN`.
- Token berlaku selama 1 jam.

Untuk mendapatkan token, kirim POST ke `/login.php` dengan Body raw JSON:

```json
{
  "username": "admin",
  "password": "admin123"
}
```

Salin nilai `token` dari respons login dan gunakan sebagai Bearer Token.

## 4. Endpoint

| Method | URL | Fungsi | Status sukses |
|---|---|---|---|
| GET | `/buku.php` | Menampilkan semua buku | 200 |
| GET | `/buku.php?id=1` | Menampilkan buku berdasarkan ID | 200 |
| POST | `/buku.php` | Menambah buku | 201 |
| PUT | `/buku.php?id=1` | Mengubah buku | 200 |
| DELETE | `/buku.php?id=1` | Menghapus buku | 200 |
| POST | `/login.php` | Login dan membuat token | 200 |

## 5. Contoh Body JSON buku

```json
{
  "judul": "Belajar PHP",
  "penulis": "Andika",
  "tahun": "2024"
}
```

## 6. Pengujian Postman

Import file `postman/REST_API_Pertemuan10.postman_collection.json` ke Postman.
Jalankan request login terlebih dahulu, lalu gunakan token yang diperoleh untuk request POST, PUT, dan DELETE.

Koleksi berisi lebih dari 8 skenario, termasuk skenario berhasil dan gagal. Untuk pengujian PUT dan DELETE, pastikan ID yang digunakan memang tersedia.

## 7. Pengujian cURL

Ganti `<TOKEN>` dengan token hasil login.

```bash
curl -i "http://localhost/REST_API_Pertemuan10/buku.php" \
  -H "X-API-Key: abc123"

curl -i -X POST "http://localhost/REST_API_Pertemuan10/buku.php" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer <TOKEN>" \
  -d '{"judul":"Belajar REST API","penulis":"Andika","tahun":"2024"}'

curl -i -X DELETE "http://localhost/REST_API_Pertemuan10/buku.php?id=1" \
  -H "Authorization: Bearer <TOKEN>"
```

## 8. Tabel hasil pengujian

Isi kolom hasil aktual setelah menjalankan request di komputer sendiri. Jangan mengisi hasil aktual sebelum pengujian dilakukan.

| Skenario | Hasil diharapkan | Hasil aktual |
|---|---|---|
| GET semua buku dengan API Key benar | 200 | Diisi setelah pengujian |
| GET buku dengan ID tersedia | 200 | Diisi setelah pengujian |
| GET buku dengan ID tidak tersedia | 404 | Diisi setelah pengujian |
| POST buku dengan data lengkap | 201 | Diisi setelah pengujian |
| POST tanpa judul | 400 | Diisi setelah pengujian |
| POST dengan tahun bukan 4 digit | 422 | Diisi setelah pengujian |
| PUT buku dengan ID tersedia | 200 | Diisi setelah pengujian |
| DELETE tanpa token | 401 | Diisi setelah pengujian |
| Method PATCH | 405 | Diisi setelah pengujian |

## Catatan

Project ini merupakan implementasi latihan berdasarkan materi Pertemuan 10. Pengujian aktual tetap perlu dilakukan di XAMPP dan Postman agar status serta respons yang dicatat sesuai hasil komputer.
