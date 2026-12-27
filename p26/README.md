# P26 – REST API Mahasiswa dan Glosarium

## Deskripsi Proyek

Proyek P26 merupakan latihan pengembangan REST API menggunakan PHP dan MySQL. Proyek ini dibuat untuk mempelajari cara membangun API, mengelola data menggunakan database, melakukan validasi input, serta menerapkan autentikasi menggunakan token.

## Teknologi yang Digunakan

- PHP 8
- MySQL
- XAMPP
- Visual Studio Code
- Thunder Client
- JavaScript (Fetch API)

## Fitur

1. Menampilkan seluruh data mahasiswa.
2. Menampilkan data mahasiswa berdasarkan ID.
3. Menambahkan data mahasiswa.
4. Mengubah data mahasiswa.
5. Menghapus data mahasiswa.
6. Validasi data menggunakan PHP.
7. Autentikasi API menggunakan Bearer Token.
8. Pembatasan hak akses admin dan pengguna baca.
9. Menampilkan data glosarium melalui REST API.
10. Mengambil data API menggunakan Fetch API.

## Struktur Folder

```text
p26/
├── api/
│   ├── mahasiswa.php
│   └── glosarium.php
├── .env
├── config.php
├── db.php
├── helpers.php
├── api_helpers.php
├── mahasiswa_repo.php
├── index.html
├── app.js
└── README.md
```

## Database

Proyek ini menggunakan database MySQL.

Tabel yang digunakan:

- `mahasiswa`: menyimpan data mahasiswa.
- `glosarium`: menyimpan istilah dan arti.

## Endpoint API

### 1. Mahasiswa

Alamat endpoint:

`http://localhost/p26/api/mahasiswa.php`

| Method | Fungsi |
|---|---|
| GET | Menampilkan seluruh mahasiswa |
| GET ?id=1 | Menampilkan mahasiswa berdasarkan ID |
| POST | Menambahkan mahasiswa |
| PUT ?id=1 | Mengubah data mahasiswa |
| DELETE ?id=1 | Menghapus mahasiswa |

Contoh body POST:

```json
{
  "nama": "Budi Santoso",
  "nim": "25523141",
  "email": "budi.santoso@example.com"
}
```

### 2. Glosarium

Alamat endpoint:

`http://localhost/p26/api/glosarium.php`

| Method | Fungsi |
|---|---|
| GET | Menampilkan seluruh glosarium |
| GET ?id=1 | Menampilkan glosarium berdasarkan ID |
| POST | Menambahkan istilah baru |

Contoh body POST:

```json
{
  "istilah": "Vitamin",
  "arti": "Zat yang membantu menjaga fungsi tubuh."
}
```

## Autentikasi API

API menggunakan Bearer Token melalui HTTP Header Authorization.

Terdapat dua jenis peran:

- **Admin:** memiliki izin untuk membaca dan mengubah data.
- **Baca:** hanya memiliki izin untuk membaca data.

Contoh header:

```text
Authorization: Bearer TOKEN_ANDA
Content-Type: application/json
```

Token disimpan dalam file konfigurasi lokal dan tidak boleh dipublikasikan.

## Cara Menjalankan Proyek

1. Install dan jalankan XAMPP.
2. Aktifkan Apache dan MySQL.
3. Simpan folder proyek di `C:\xampp\htdocs\p26`.
4. Buat database dan tabel sesuai kebutuhan proyek.
5. Atur konfigurasi database dan token melalui file `.env`.
6. Buka proyek melalui browser:

`http://localhost/p26/`

7. Pengujian endpoint dapat dilakukan menggunakan Thunder Client atau Postman.

## Pengujian API

Pengujian dilakukan menggunakan Thunder Client dengan beberapa metode HTTP.

Status respons yang diuji antara lain:

- 200 OK
- 201 Created
- 400 Bad Request
- 401 Unauthorized
- 403 Forbidden
- 404 Not Found
- 405 Method Not Allowed
- 422 Unprocessable Entity
- 500 Internal Server Error

## Bantuan AI

Dalam pengerjaan proyek ini, AI (ChatGPT) digunakan sebagai alat bantu pembelajaran dan pengembangan, antara lain untuk:

- Membantu memahami konsep REST API dan JSON.
- Membantu menjelaskan kode PHP dan koneksi database.
- Membantu proses debugging ketika terjadi error.
- Membantu pengujian endpoint menggunakan Thunder Client.
- Membantu penyusunan dokumentasi proyek.

Seluruh proses implementasi, pengujian, dan penyesuaian kode dilakukan serta diperiksa kembali oleh mahasiswa.

---

**Nama:** Naufal Raffy Pasya

**NIM:** 25523139

**Mata Kuliah:** Pemrograman Aplikasi Berbasis Web (PABW)