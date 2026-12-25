# Tugas 1 & 2 Pemrograman Web Service — REST API Wilayah (City & District)

- **Nama:** Muhammad Riefqi Sadina Arsyad
- **NIM:** 24010110005

## Perhitungan Nomor Provinsi

- **Dua digit terakhir NIM:** `05`
- **Rumus:** `(05 mod 38) + 1 = 5 + 1 = 6`
- **Provinsi:** Sumatera Selatan (Kode Kemendagri: `16`, Kode Seeder: `SUMSEL`)

## Daftar Endpoint API

### City

| Method              | Endpoint                             | Keterangan                                                           |
| :------------------ | :----------------------------------- | :------------------------------------------------------------------- |
| `GET`             | `/api/cities`                      | Daftar kota (paginasi 10/halaman, urut berdasarkan `code`)         |
| `GET`             | `/api/provinces/{province}/cities` | Daftar kota dalam satu provinsi                                      |
| `GET`             | `/api/cities/{city}`               | Detail kota beserta data induk (`province`)                        |
| `POST`            | `/api/cities`                      | Tambah data kota baru                                                |
| `PUT` / `PATCH` | `/api/cities/{city}`               | Ubah data kota (`PUT` wajib lengkap, `PATCH` boleh sebagian)     |
| `DELETE`          | `/api/cities/{city}`               | Hapus kota (soft delete, menolak `409` jika masih punya kecamatan) |

### District

| Method              | Endpoint                         | Keterangan                                                            |
| :------------------ | :------------------------------- | :-------------------------------------------------------------------- |
| `GET`             | `/api/districts`               | Daftar kecamatan (paginasi 10/halaman, urut berdasarkan `code`)     |
| `GET`             | `/api/cities/{city}/districts` | Daftar kecamatan dalam satu kota                                      |
| `GET`             | `/api/districts/{district}`    | Detail kecamatan beserta data induk (`city`)                        |
| `POST`            | `/api/districts`               | Tambah data kecamatan baru                                            |
| `PUT` / `PATCH` | `/api/districts/{district}`    | Ubah data kecamatan (`PUT` wajib lengkap, `PATCH` boleh sebagian) |
| `DELETE`          | `/api/districts/{district}`    | Hapus kecamatan (soft delete)                                         |

## Tugas 3: Mengamankan API Wilayah dengan JWT dan Hak Akses

### Tabel Hak Akses

| Endpoint                                                      | Tanpa Token | user | operator | admin |
| :------------------------------------------------------------ | :---------: | :--: | :------: | :---: |
| GET semua endpoint provinces, cities, districts               |     401     | 200 |   200   |  200  |
| POST, PUT, PATCH, DELETE /api/provinces                       |     401     | 403 |   403   |  ✓  |
| POST, PUT, PATCH, DELETE /api/cities dan /api/districts       |     401     | 403 |    ✓    |  ✓  |
| POST /api/cities/{id}/restore dan /api/districts/{id}/restore |     401     | 403 |   403   |  ✓  |

### Contoh Respons Restore

#### Berhasil (200 OK)

```json
{
  "data": {
    "id": 5,
    "province_id": 3,
    "code": "99.99",
    "name": "Kota Uji",
    "created_at": "2026-12-25T12:56:53.000000Z",
    "updated_at": "2026-12-25T12:59:32.000000Z"
  }
}
```

#### Ditolak - Induk Terhapus (409 Conflict)

```json
{
  "message": "Province is deleted."
}
```
