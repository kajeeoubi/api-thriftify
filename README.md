# API Thriftify Mobile

Backend API sederhana berbasis PHP + MySQL untuk aplikasi Thriftify Mobile.

## Teknologi

- PHP (native)
- MySQL (mysqli)
- RajaOngkir API (cek ongkir dan pencarian kota)

## Struktur Folder

- `avatar/` menyimpan file avatar pengguna
- `bukti_bayar/` menyimpan file bukti transfer
- `gambar/` menyimpan gambar produk

## Konfigurasi

Edit file `koneksimysql.php`:

```php
define('host', 'localhost');
define('user', 'root');
define('password', '');
define('database', 'thriftify_mobile');
```

Pastikan database dan tabel sudah tersedia sesuai query di source code.

## Cara Menjalankan

1. Jalankan web server (contoh: Laragon/Apache).
2. Letakkan project di document root.
3. Import database `thriftify_mobile`.
4. Akses endpoint melalui browser/Postman/client mobile.

Contoh base URL lokal:

```text
http://localhost/thriftify_mobile/
```

## Daftar Endpoint

Semua endpoint mengembalikan JSON.

### Auth

#### `POST /register.php`
- Body form-data:
  - `nama` (string)
  - `email` (string, format email)
  - `password` (string, minimal 6 karakter)
- Response sukses:

```json
{
  "result": 1
}
```

#### `POST /login.php`
- Body form-data:
  - `email` (string)
  - `password` (string)
- Response sukses:

```json
{
  "result": 1,
  "data": {
    "id": 1,
    "nama": "User",
    "email": "user@mail.com",
    "status": 1
  }
}
```

### Profil Pengguna

#### `GET /ambil_profile.php?email={email}`
- Query:
  - `email` (string)
- Response:

```json
{
  "result": 1,
  "data": {
    "id": 1,
    "email": "user@mail.com",
    "nama": "User",
    "alamat": "...",
    "kota": "...",
    "provinsi": "...",
    "kode_pos": "...",
    "no_hp": "...",
    "avatar": "nama_file.jpg"
  }
}
```

#### `POST /perbarui_profile.php`
- Body form-data:
  - `email`, `nama`, `alamat`, `kota`, `provinsi`, `no_hp`, `kode_pos`
- Response:

```json
{
  "result": 1
}
```

#### `POST /perbarui_sandi.php`
- Body form-data:
  - `email`, `sandi_lama`, `sandi_baru`
- Response contoh:

```json
{
  "result": 1,
  "msg": "Kata sandi berhasil diperbarui"
}
```

#### `POST /perbarui_avatar.php`
- Body form-data (multipart):
  - `email` (string)
  - `avatar` (file)
- Response:

```json
{
  "result": 1,
  "avatar_url": "unik_nama_file.jpg"
}
```

### Produk

#### `GET /produk.php`
- Ambil semua produk.
- Response: array data produk.

#### `GET /produk_populer.php`
- Ambil 6 produk terpopuler berdasarkan `viewer`.
- Response: array data produk.

#### `POST /perbarui_viewer.php`
- Body form-data:
  - `id` (id produk)
- Response:

```json
{
  "result": 1
}
```

### Keranjang

#### `GET /ambil_keranjang.php?id_pengguna={id}`
- Query:
  - `id_pengguna` (int)
- Response:

```json
{
  "result": 1,
  "data": [
    {
      "id": 1,
      "jumlah": 2,
      "nama_produk": "Produk",
      "harga": "50000",
      "gambar": "foto.jpg",
      "berat": "250"
    }
  ]
}
```

#### `POST /tambah_keranjang.php`
- Body form-data:
  - `id_pengguna`, `id_produk`, `jumlah`
- Menambah item baru atau menambahkan jumlah item jika sudah ada.

#### `POST /hapus_keranjang.php`
- Body form-data:
  - `id` (id row keranjang)

#### `POST /kurangi_keranjang.php`
- Body form-data:
  - `id` (id row keranjang)
  - `jumlah` (nilai pengurangan)
- Jika jumlah akhir <= 0, item dihapus otomatis.

#### `POST /tambah_jumlah_keranjang.php`
- Body form-data:
  - `id` (id row keranjang)
  - `jumlah` (nilai penambahan)

### Checkout & Pesanan

#### `POST /checkout.php`
- Body form-data:
  - `id_pengguna`
  - `nama_penerima`
  - `alamat_lengkap`
  - `no_hp`
  - `kurir`
  - `layanan_kurir`
  - `biaya_ongkir` (numeric)
  - `total_harga_produk` (numeric)
  - `total_bayar` (numeric)
  - `metode_bayar` (`transfer`/`cod`, default `transfer`)
  - `produk` (JSON array, contoh di bawah)

Contoh `produk`:

```json
[
  {
    "id_produk": 1,
    "jumlah": 2,
    "harga": 50000,
    "subtotal": 100000
  }
]
```

Response sukses:

```json
{
  "result": 1,
  "message": "Pesanan berhasil dibuat.",
  "data": {
    "id_pesanan": 10
  }
}
```

#### `GET /riwayat_pesanan.php?id_pengguna={id}`
- Query:
  - `id_pengguna` (int)
- Response berisi daftar pesanan pengguna.

#### `GET /detail_pesanan.php?id_pesanan={id}`
- Query:
  - `id_pesanan` (int)
- Response berisi detail pesanan + daftar produk.

#### `POST /upload_bukti_bayar.php`
- Body form-data (multipart):
  - `id_pesanan` (int)
  - `bukti_bayar` (file)
- Saat sukses, status pesanan diubah jadi `diproses`.

### Ongkir & Kota (RajaOngkir)

#### `GET /ambil_kota.php?city={nama_kota}&province={nama_provinsi}`
- Mencari kota spesifik dari API RajaOngkir.

#### `POST /cek_ongkir.php`
- Body form-data:
  - `destination` (city id RajaOngkir)
  - `weight` (gram, default `1000`)
  - `courier` (`jne`/`pos`/`tiki`)
- `origin` diset statis ke `399` (Semarang) di source code.

## Endpoint Admin Sederhana (Form HTML)

Endpoint ini bukan JSON API utama, tapi halaman form web:

- `tambah_produk.php`
- `tambah_kategori.php`

## Catatan Penting

- API key RajaOngkir masih hardcoded di source (`ambil_kota.php`, `cek_ongkir.php`). Disarankan pindah ke environment variable.
- Untuk upload file, pastikan permission folder `avatar/`, `bukti_bayar/`, dan `gambar/` sudah benar.
- Mayoritas endpoint menerima `application/x-www-form-urlencoded` atau `multipart/form-data`.
