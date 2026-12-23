# Data Instruktur & Coach

Aplikasi direktori instruktur dan coach berbasis Laravel. Fitur yang tersedia:

- Menambah, mengubah, dan menghapus data instruktur.
- Mencari instruktur berdasarkan nama dan nomor lisensi.
- Validasi data dan keunikan nomor lisensi.

## Persiapan

Pastikan PHP 8.3 atau lebih baru dan Composer sudah terpasang. Dari folder `Data Instruktur`, jalankan:

```powershell
composer install
Copy-Item .env.example .env
New-Item -ItemType File -Path database\database.sqlite -Force
php artisan key:generate
php artisan migrate --seed
php artisan admin:create
php artisan serve
```

Buat akun admin saat diminta oleh perintah `admin:create`; password dimasukkan secara tersembunyi dan minimal 12 karakter. Buka alamat yang ditampilkan oleh `artisan serve` (biasanya `http://127.0.0.1:8000`) lalu login melalui `/admin/login`. Admin dapat mengelola data instruktur, sementara akun viewer hanya dapat melihatnya.

Secara default aplikasi menggunakan SQLite. Untuk MySQL, ubah `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`. Migration instruktur akan mempertahankan tabel `instruktur` yang sudah ada, sehingga bisa digunakan dengan database lama; jalankan `php artisan migrate --seed` setelah koneksi dikonfigurasi.

## API Instruktur

Endpoint menerima dan mengembalikan JSON. Admin dan viewer yang sudah login melalui `/admin/login` dapat membaca data; hanya admin yang dapat menambah, mengubah, atau menghapus. Untuk permintaan perubahan, sertakan cookie sesi dan CSRF token.

| Method | Endpoint | Akses |
| --- | --- | --- |
| `GET` | `/api/instruktur` | Admin/viewer |
| `GET` | `/api/instruktur/{id}` | Admin/viewer |
| `POST` | `/api/instruktur` | Admin |
| `PUT` / `PATCH` | `/api/instruktur/{id}` | Admin |
| `DELETE` | `/api/instruktur/{id}` | Admin |

Body `POST`, `PUT`, dan `PATCH` menggunakan field `nama`, `nomor_lisensi`, dan `cabang_olahraga`.

## Pengujian

```powershell
php artisan test
```
