# DimsumOrder

Aplikasi web sederhana untuk pemesanan dimsum, dibuat untuk praktikum **Komputasi Awan: Virtualisasi Proyek menggunakan Docker pada Microsoft Azure Virtual Machine**.

Fokus project ini adalah containerisasi: Dockerfile, Docker Compose, network, volume, healthcheck, pengujian persistensi, dan deployment ke Azure VM.

## Fitur

- **Dashboard:** jumlah pesanan, total penjualan, jumlah menu.
- **Menu Dimsum:** nama, harga, stok.
- **Pemesanan:** nama pelanggan, pilih menu dan jumlah, total dihitung otomatis. Disimpan dengan transaksi database dan pemeriksaan stok.
- **Data Pesanan:** daftar, detail, dan hapus pesanan (stok dikembalikan).

## Teknologi

| Komponen | Versi |
|----------|-------|
| Laravel | 12 (Blade + CSS sederhana) |
| PHP-FPM | 8.3 (Alpine) |
| Nginx | 1.27 (Alpine) |
| MySQL | 8.4 |
| Docker Compose | v2 / plugin |

## Arsitektur Docker

```
Browser --> web (Nginx :80) --[dimsum_frontend]--> app (PHP-FPM :9000) --[dimsum_backend]--> db (MySQL 8.4)
                                                                                         volume: dimsum_mysql_data
```

- `dimsum_backend` bersifat `internal`, sehingga database tidak dapat diakses dari luar.
- Aplikasi terhubung ke database melalui nama service `db`.
- Urutan start dijaga dengan `depends_on` + `condition: service_healthy`.
- Saat container `app` start, entrypoint menjalankan migration, seeder, dan cache Laravel.

## Menjalankan dengan Docker

```bash
git clone https://github.com/JinggaAmelia23/dimsum-order.git
cd dimsum-order

# 1. Siapkan environment variable (isi APP_KEY dan password)
cp docker/env/app.env.example docker/env/app.env
cp docker/env/db.env.example docker/env/db.env
#    APP_KEY dapat dibuat dengan:
#    docker run --rm php:8.3-cli php -r "echo 'base64:'.base64_encode(random_bytes(32)).PHP_EOL;"
#    DB_PASSWORD (app.env) harus sama dengan MYSQL_PASSWORD (db.env)

# 2. Jalankan (default port 8081; di server gunakan APP_PORT=80)
docker compose up -d --build
docker compose ps
```

Buka `http://localhost:8081` (atau `http://<IP-server>` jika `APP_PORT=80`).

## Struktur penting

| Path | Keterangan |
|------|------------|
| `Dockerfile` | Image aplikasi Laravel (PHP-FPM) |
| `docker/php/` | `php.ini` dan `entrypoint.sh` |
| `docker/nginx/` | Konfigurasi dan Dockerfile Nginx |
| `docker/env/*.env.example` | Contoh environment variable (file `.env` asli tidak di-commit) |
| `docker-compose.yaml` | Definisi service, network, volume, healthcheck |
| `dokumentasi/` | Dokumentasi pengerjaan, daftar dan file screenshot |

## Dokumentasi

- [Dokumentasi pengerjaan](dokumentasi/DOKUMENTASI_PENGERJAAN.md)
- [Daftar screenshot](dokumentasi/DAFTAR_SCREENSHOT.md)
