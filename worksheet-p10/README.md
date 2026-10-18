# Pertemuan 10 — Fetch, Async/Await, dan JSON

Proyek ini melanjutkan profil Punishing: Gray Raven dari Meeting 9. Feed briefing tambahan mengambil kiriman contoh dari API publik, membaca respons JSON, lalu menampilkannya di halaman dengan keadaan loading, berhasil, gagal, dan kosong.

## Menjalankan halaman

Dari folder `worksheet-p10/`, jalankan server lokal:

```powershell
python -m http.server 8000
```

Buka `http://localhost:8000/profile.html`. Halaman memakai ES module, jadi jalankan lewat server lokal dan bukan melalui `file://`.

Folder `css/` kini berisi enam stylesheet yang dipakai berurutan: `bootstrap.min.css`, `base.css`, `layout.css`, `components.css`, `theme.css`, dan `responsive.css`. Empat modul terakhir memindahkan aturan desain P9 yang sebelumnya berada di elemen `<style>` HTML; deklarasi CSS-nya dipertahankan.

## Alur data Meeting 10

- Alamat API disimpan satu kali di bagian atas `js/api.js`: `https://jsonplaceholder.typicode.com/posts?userId=1`.
- `getPosts()` di `js/api.js` memanggil `fetch`, mencatat status dan `response.ok`, memeriksa `response.ok` sebelum membaca isi respons, lalu mengembalikan array hasil `response.json()`.
- `loadRemotePosts()` di `js/app.js` memanggil fungsi API dan meneruskan kegagalan kepada pemanggil.
- `js/dom.js` mengatur status proses, membangun kartu berlabel bahasa Indonesia memakai `createElement` dan `textContent`, menampilkan pesan gagal, serta menangani array kosong. Kartu menampilkan `id` dan `userId` dari respons; teks contoh `title` dan `body` dari layanan memang berbahasa Inggris dan tidak ditampilkan.
- Hanya `js/api.js` yang menjalankan `fetch()`. File HTML dan data profil P9 tetap dipakai.
- `getPosts` adalah nama fungsi yang diekspor untuk dipakai oleh modul lain.

API ini menyediakan data contoh tanpa access key. Filter `userId=1` memberi 10 kiriman contoh. Judul dan isi kiriman dipakai sebagai data latihan, bukan sebagai informasi resmi Punishing: Gray Raven. Dokumentasi dan bentuk respons dapat dilihat di [JSONPlaceholder](https://jsonplaceholder.typicode.com/).

## Bentuk data dan arah JSON

Respons berupa array object. Setiap kiriman memiliki `userId` (number), `id` (number), `title` (string), dan `body` (string). Contoh akses: `posts[0].title` atau `posts.forEach((post) => ...)`. Pada struktur ini tidak ada field boolean/null; untuk baris tersebut tulis “tidak ada pada respons ini”.

```js
const value = JSON.parse('{"title":"Briefing"}'); // teks JSON menjadi nilai JavaScript
const text = JSON.stringify(value); // nilai JavaScript menjadi teks JSON
```

Untuk respons jaringan, `response.json()` membaca teks respons dan mengubahnya menjadi nilai JavaScript. Karena proyek ini hanya membaca data dengan GET, `JSON.stringify()` dijelaskan sebagai arah sebaliknya dan tidak diperlukan untuk mengirim permintaan.

## Keadaan antarmuka

| Keadaan | Kondisi | Yang terlihat |
| --- | --- | --- |
| Loading | Permintaan belum selesai | “Memuat kiriman dari jaringan...” |
| Success | Array berisi kiriman | Kartu kiriman dan jumlah item |
| Failure | Jaringan gagal, status bukan 2xx, atau JSON tidak valid | Pesan kegagalan pada halaman |
| Empty | Respons valid berisi array kosong | “Belum ada kiriman untuk ditampilkan.” |

Untuk mengumpulkan bukti worksheet, simpan tangkapan layar halaman pada keadaan berhasil, gagal, kosong, dan/atau loading setelah setiap keadaan diperiksa di browser.

## Referensi pengujian worksheet

- **A.3:** Catat alamat API di atas dan ambil status, nilai `response.ok`, serta `Content-Type` dari Network → Headers.
- **B.3 / E.4:** Untuk uji gagal, sementara ubah alamat API menjadi alamat yang tidak tersedia atau putuskan jaringan, lalu muat ulang. Kembalikan alamat sebelum disimpan.
- **D.2 / F.1 empty:** Untuk uji kosong, sementara tambahkan `window.render = renderPosts;` setelah definisi `renderPosts` di `js/dom.js`, lalu jalankan `render([])` di Console. Ambil bukti dan hapus kembali baris uji tersebut.
- **F.1 loading:** Gunakan Network throttling di DevTools, muat ulang, dan simpan tangkapan layar saat pesan loading terlihat.
- **C.2:** Root respons adalah array `posts`. Setiap `posts[0]` adalah object; `posts[0].title` berupa teks dan `posts[0].id` berupa angka. Respons ini tidak memiliki field boolean/null.
- **D.2:** Pemetaan keadaan ada pada tabel di atas.
- **F.5:** `fetch` tidak menolak Promise hanya karena status HTTP 404; `await` digunakan di fungsi `async` pada latihan ini; keadaan kosong ditampilkan saat array memiliki panjang nol.

Jawaban singkat F.5 dalam bahasa Inggris:

1. `fetch` does not reject for HTTP 404; check `response.ok` and throw an error yourself.
2. `await` is used inside an `async` function in this exercise, not inside a regular function.
3. The empty state is often forgotten; check `posts.length === 0` and show a message.

Contoh baris E.4 yang dapat dipakai bila memang dialami saat pengujian:

| Symptom | Cause | Fix |
| --- | --- | --- |
| Status 404 appeared | The API address was wrong; `fetch` still returned a response | Check `response.ok` before `response.json()` |
| The feed showed a network error | The network request failed | Catch the rejection and show `error.message` in the status area |
| A valid response had no cards | The response array was empty | Render the empty-state message when `posts.length === 0` |

Isi A.3, B.3, F.1, F.2, dan F.4 dari hasil yang benar-benar terlihat di browser Anda; contoh kasus E.4 juga hanya dicatat jika sudah diuji.

## Deklarasi bantuan AI

AI membantu menyusun contoh data layer `js/api.js`, pemanggil API di `js/app.js`, rendering feed empat keadaan di `js/dom.js`, dan catatan Meeting 10 ini. Profil, tema, aset, formulir, filter, dan data proyek berasal dari pekerjaan Meeting 9. Sebelum mengumpulkan, saya akan meninjau kode, mengisi hasil pengujian yang benar-benar saya amati, dan memastikan saya dapat menjelaskan setiap bagian.
