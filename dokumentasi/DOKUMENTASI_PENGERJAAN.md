# Dokumentasi Pengerjaan DimsumOrder

Catatan teknis pengerjaan praktikum "Virtualisasi Proyek menggunakan Docker pada Microsoft Azure Virtual Machine".
Semua hasil di bawah ini berasal dari perintah yang benar-benar dijalankan.

## FASE 1: Pemeriksaan lingkungan dan persiapan Laravel (17 Desember 2026)

### Hasil pemeriksaan lingkungan

| Komponen | Perintah | Hasil |
|----------|----------|-------|
| PHP | `php -v` | PHP 8.2.12 (XAMPP, `C:\xampp\php\php.exe`) |
| Ekstensi PHP | `php -m` | pdo_mysql, mbstring, openssl, fileinfo, tokenizer, xml, ctype, curl, zip, bcmath tersedia |
| Composer | `composer --version` | 2.10.3 |
| Node.js / NPM | `node -v`, `npm -v` | v26.13.0 / 11.20.0 |
| Git | `git --version` | 2.56.0.windows.2 |
| Docker | `docker --version` | 29.8.2 |
| Docker Compose | `docker compose version` | v5.5.1 |
| VS Code | `code --version` | 1.149.0 |
| Database XAMPP | `mysql --version` | MariaDB 10.4.32 (bukan MySQL 8.4) |

Tidak ada software yang perlu diinstal. Docker Desktop awalnya belum berjalan, lalu dinyalakan dan engine siap.

### Pembuatan project

Folder `D:\Semester 5\dimsum-order` belum ada sebelum pengerjaan.

```powershell
cd "D:\Semester 5"
composer create-project laravel/laravel:^12.0 dimsum-order
php artisan --version   # Laravel Framework 12.77.0
```

Log lengkap: `dokumentasi/log/composer-create-project.log`.

### Kendala dan solusi

1. **Laravel 11 diblokir Composer.** Perintah `composer create-project laravel/laravel:^11.0` gagal karena seluruh versi `laravel/framework` 11.x ditandai memiliki advisori keamanan (Laravel 11 sudah melewati masa dukungan keamanan). Solusi: atas persetujuan, digunakan **Laravel 12**, yang struktur folder dan cara kerjanya hampir sama dengan Laravel 11 dan masih didukung. Folder setengah jadi dari percobaan pertama dihapus lalu project dibuat ulang.
2. **Database XAMPP adalah MariaDB 10.4**, bukan MySQL 8.4. Rencana: pengujian lokal memakai container MySQL 8.4 agar versi database sama dengan lingkungan Docker dan Azure.
3. **Port 8080 sudah dipakai** proses lain (Java) di laptop, sehingga aplikasi akan memakai port lain.

## FASE 2: Pembuatan aplikasi DimsumOrder (17 Desember 2026)

### Perintah

```powershell
php artisan make:model Menu -m
php artisan make:model Order -m
php artisan make:model OrderItem -m
php artisan make:controller DashboardController
php artisan make:controller MenuController
php artisan make:controller OrderController
php artisan make:seeder MenuSeeder
```

### File yang dibuat atau diubah

| File | Isi |
|------|-----|
| `database/migrations/*_create_menus_table.php` | Tabel `menus`: id, name (unik), price, stock, description, timestamps |
| `database/migrations/*_create_orders_table.php` | Tabel `orders`: id, customer_name, total_price, timestamps |
| `database/migrations/*_create_order_items_table.php` | Tabel `order_items`: id, order_id (FK, cascade), menu_id (FK, restrict), quantity, price, timestamps |
| `app/Models/Menu.php`, `Order.php`, `OrderItem.php` | Model dan relasi: Order hasMany OrderItem, OrderItem belongsTo Order & Menu, Menu hasMany OrderItem |
| `database/seeders/MenuSeeder.php`, `DatabaseSeeder.php` | Data awal 4 menu (Ayam 15.000, Mentai 20.000, Udang 18.000, Mozarella 20.000) |
| `app/Http/Controllers/DashboardController.php` | Jumlah pesanan, total penjualan, jumlah menu, 5 pesanan terbaru |
| `app/Http/Controllers/MenuController.php` | Daftar menu |
| `app/Http/Controllers/OrderController.php` | Daftar, form, simpan, detail, dan hapus pesanan |
| `routes/web.php` | Route `/`, `/menu`, `/pesanan` (resource: index, create, store, show, destroy) |
| `resources/views/layouts/app.blade.php` + `dashboard`, `menus/index`, `orders/create`, `orders/index`, `orders/show` | Tampilan Blade |
| `public/css/app.css` | CSS sederhana dan responsif (tanpa framework/build tool) |
| `app/Providers/AppServiceProvider.php` | Directive Blade `@rupiah()` untuk format Rupiah |
| `config/app.php` | Zona waktu `Asia/Jakarta` |

### Penjelasan logika pemesanan

- Form pemesanan menampilkan semua menu dengan input jumlah. JavaScript menghitung subtotal dan total secara otomatis di browser.
- Saat disimpan, server **tidak memakai harga dari browser**. Harga diambil ulang dari tabel `menus`.
- Proses simpan memakai `DB::transaction()`: membuat `orders`, membuat `order_items`, dan mengurangi stok. Jika salah satu gagal, semuanya dibatalkan.
- Baris menu dikunci dengan `lockForUpdate()` agar stok tidak dipakai dua pesanan bersamaan.
- Stok diperiksa sebelum pesanan disimpan. Jika kurang, muncul pesan "Stok ... tidak cukup" dan tidak ada data yang tersimpan.
- Menghapus pesanan juga memakai transaksi: stok dikembalikan, lalu pesanan dihapus (detail ikut terhapus lewat `cascadeOnDelete`).

## FASE 3: Database dan pengujian lokal (17 Desember 2026)

### Database lokal MySQL 8.4

XAMPP hanya berisi MariaDB 10.4, jadi untuk pengujian lokal dipakai container MySQL 8.4 (port 3307, hanya bisa diakses dari laptop sendiri):

```powershell
docker run -d --name dimsum-mysql-lokal -p 127.0.0.1:3307:3306 `
  -e MYSQL_ROOT_PASSWORD=<rahasia> -e MYSQL_DATABASE=dimsum_order `
  -e MYSQL_USER=dimsum -e MYSQL_PASSWORD=<rahasia> `
  -v dimsum_mysql_lokal:/var/lib/mysql mysql:8.4
```

Pengaturan `.env` (password tidak ditampilkan):

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=dimsum_order
DB_USERNAME=dimsum
```

```powershell
php artisan migrate --seed
php artisan serve --host=127.0.0.1 --port=8000
```

Versi server database terverifikasi: **MySQL 8.4.13**.

### Hasil pengujian lokal

| No | Pengujian | Hasil |
|----|-----------|-------|
| 1 | Buka dashboard `http://127.0.0.1:8000` | Berhasil: Jumlah Pesanan 0, Total Penjualan Rp0, Jumlah Menu 4 |
| 2 | Halaman menu `/menu` | Berhasil: 4 menu tampil dengan harga dan stok |
| 3 | Total otomatis di form | Ayam 2 + Mentai 1 + Udang 3 = Rp104.000 tampil otomatis |
| 4 | Simpan pesanan "Budi Santoso" | Berhasil, diarahkan ke Detail Pesanan #1 dengan pesan "Pesanan berhasil disimpan" |
| 5 | Stok berkurang | Ayam 50→48, Mentai 40→39, Udang 40→37 |
| 6 | Pesan melebihi stok (Mozarella 999) | Ditolak: "Stok Dimsum Mozarella tidak cukup (sisa 30)", tidak ada data tersimpan |
| 7 | Simpan tanpa memilih menu | Ditolak: "Pilih minimal satu menu dengan jumlah lebih dari 0." |
| 8 | Hapus pesanan #2 (Mozarella 5) | Berhasil, stok Mozarella kembali 25→30 |
| 9 | Dashboard setelah pengujian | Jumlah Pesanan 1, Total Penjualan Rp104.000 |
| 10 | Cek langsung di MySQL | Tabel `orders` dan `order_items` berisi data pesanan #1 sesuai tampilan |

### Kendala dan solusi

1. **Seeder menimpa stok.** Versi awal `MenuSeeder` memakai `updateOrCreate`, sehingga saat `db:seed` dijalankan ulang stok kembali ke nilai awal walaupun sudah ada pesanan. Solusi: diganti `firstOrCreate` (hanya membuat menu yang belum ada), lalu stok dikoreksi ke nilai yang benar (48, 39, 37, 30) dan diverifikasi bahwa seed ulang tidak lagi mengubah stok.
2. **Perintah mysql dengan tanda kutip ganda gagal di Windows PowerShell 5.1** (ERROR 1064). Solusi: query SQL dikirim lewat pipe (`'SQL' | docker exec -i ...`), dan password diambil dari variabel environment di dalam container sehingga tidak tampil di layar.

## FASE 4: Dockerfile, Nginx, dan Docker Compose (17 Desember 2026)

### Arsitektur

```
Browser --> [web: Nginx :80] --(dimsum_frontend)--> [app: PHP-FPM :9000] --(dimsum_backend)--> [db: MySQL 8.4 :3306]
                 port host 8081                                                                volume dimsum_mysql_data
```

- `dimsum_frontend`: web dan app. Hanya web yang membuka port ke host.
- `dimsum_backend` (`internal: true`): app dan db. Database tidak bisa diakses dari luar dan tidak punya akses internet.
- Aplikasi terhubung ke database dengan `DB_HOST=db` (nama service), bukan `localhost`.

### File yang dibuat

| File | Fungsi |
|------|--------|
| `Dockerfile` | Image aplikasi dari `php:8.3-fpm-alpine`, ekstensi `pdo_mysql bcmath opcache zip`, Composer dari image `composer:2`, `composer install --no-dev`, permission `storage` dan `bootstrap/cache` untuk `www-data`, HEALTHCHECK port 9000 |
| `docker/php/php.ini` | Pengaturan PHP production (memory, opcache, zona waktu) |
| `docker/php/entrypoint.sh` | Saat container start: cek APP_KEY, `migrate --force`, `db:seed --force`, cache config/route/view, lalu menjalankan `php-fpm` |
| `.dockerignore` | Mengecualikan `.env`, `vendor`, `dokumentasi`, file rahasia, dan cache dari image |
| `docker/nginx/default.conf` | Nginx: root `public`, `try_files` untuk routing Laravel, `fastcgi_pass app:9000`, blokir file tersembunyi (`.env`) |
| `docker/nginx/Dockerfile` | Image Nginx `nginx:1.27-alpine` berisi konfigurasi dan folder `public`, HEALTHCHECK ke `/up` |
| `docker-compose.yaml` | Service `db`, `app`, `web`; network `dimsum_frontend` & `dimsum_backend`; volume `dimsum_mysql_data`; healthcheck; `depends_on` dengan `condition: service_healthy` |
| `docker/env/app.env.example`, `docker/env/db.env.example` | Contoh environment variable (tanpa password) |
| `docker/env/app.env`, `docker/env/db.env` | Environment variable asli berisi APP_KEY dan password acak. **Tidak** dimasukkan ke image (`.dockerignore`) dan ke git (`.gitignore`) |

### Urutan start (depends_on + healthcheck)

1. `db` start. Healthy jika `mysqladmin ping` dengan user aplikasi berhasil.
2. `app` baru start setelah `db` healthy. Healthy jika PHP-FPM menerima koneksi di port 9000.
3. `web` baru start setelah `app` healthy. Healthy jika `http://127.0.0.1/up` (route health Laravel) membalas 200.

### Perintah

```powershell
docker compose config --quiet   # validasi file compose
docker compose build            # log: dokumentasi/log/docker-compose-build.log
```

Hasil build: `dimsum-order-app:1.0` (216 MB), `dimsum-order-web:1.0` (73.6 MB).

## FASE 5: Pengujian container, network, volume, dan healthcheck (17 Desember 2026)

| No | Pengujian | Perintah | Hasil |
|----|-----------|----------|-------|
| 1 | Menjalankan semua service | `docker compose up -d` | Network, volume, dan 3 container dibuat. Start pertama db butuh ±89 detik (inisialisasi MySQL) |
| 2 | Daftar container | `docker ps` | dimsum-web, dimsum-app, dimsum-db berstatus `Up (healthy)`; web memetakan port 8081→80 |
| 3 | Status compose | `docker compose ps` | Ketiga service running dan healthy |
| 4 | Log | `docker compose logs` | db: `ready for connections` MySQL 8.4.13; app: migration + seeder DONE, `fpm is running`; web: `/up` 200 |
| 5 | Healthcheck | `docker inspect --format '{{.State.Health.Status}}'` | db, app, web = `healthy`, failing_streak 0 |
| 6 | Akses browser | `http://127.0.0.1:8081` | Dashboard, menu, form tampil normal; CSS 200; `/.env` ditolak 403 |
| 7 | Simpan pesanan | Form di browser | Pesanan #1 "Rina Docker" (Mentai 2, Mozarella 1) = Rp60.000 tersimpan |
| 8 | Cek MySQL container | `docker compose exec -T db mysql ...` | Data orders dan order_items sesuai, stok Mentai 40→38, Mozarella 30→29 |
| 9 | Network | `docker network ls`, `docker network inspect` | `dimsum_frontend` (web, app), `dimsum_backend` internal=true (db, app). `app` dapat resolve `db`; `web` tidak dapat resolve `db` (exit code 2) karena beda network |
| 10 | Volume | `docker volume inspect dimsum_mysql_data` | Volume lokal terpasang ke `/var/lib/mysql` di dimsum-db |
| 11 | Restart container aplikasi | `docker compose restart app` | Setelah app healthy kembali, halaman `/pesanan` 200 dan data "Rina Docker" masih ada |
| 12 | Buat ulang container tanpa menghapus volume | `docker compose down` lalu `docker compose up -d` (tanpa `-v`) | Container dan network dihapus, volume tetap ada. Setelah dibuat ulang (db healthy 24 detik), pesanan #1 masih tersimpan |

### Kendala dan solusi

1. **502 Bad Gateway sesaat setelah `docker compose restart app`.** Pada percobaan pertama, halaman diakses saat container app masih menjalankan migration di entrypoint, sehingga Nginx belum bisa meneruskan request ke PHP-FPM. Setelah menunggu status app kembali `healthy` (±25 detik), halaman normal (200). Ini perilaku wajar saat restart; healthcheck dipakai untuk mengetahui kapan aplikasi benar-benar siap.
2. **Screenshot `docker compose up -d` pertama tertangkap sebelum selesai** karena inisialisasi MySQL pertama kali lama (±89 detik). Hasil akhir (semua healthy) didokumentasikan pada screenshot berikutnya dan pada pengujian recreate.

## FASE 6: Deployment ke Azure Virtual Machine (17 Desember 2026)

### Informasi VM

| Item | Nilai |
|------|-------|
| Nama VM | jinggaameliaputri |
| OS | Ubuntu 24.04.5 LTS |
| IP publik | 70.153.139.134 |
| User SSH | jingga (login dengan SSH key) |
| NSG | jinggaameliaputri-nsg (port 22 dan 80 sudah diizinkan sebelumnya, tidak ada perubahan aturan) |

### Langkah dan perintah

```powershell
# 1. Koneksi SSH dari laptop
ssh jingga@70.153.139.134
```

```bash
# 2. Cek Docker (ternyata sudah terpasang dari praktikum sebelumnya)
docker --version            # Docker version 29.1.3
docker compose version      # Docker Compose version 2.40.3

# 3. Ambil source code dari GitHub
git clone https://github.com/JinggaAmelia23/dimsum-order.git
cd dimsum-order

# 4. Environment production: password dan APP_KEY dibuat acak langsung di VM
#    (openssl rand), file diberi izin 600 dan tidak pernah dikirim ke GitHub
cp docker/env/app.env.example docker/env/app.env   # lalu isi APP_KEY, DB_PASSWORD, APP_URL
cp docker/env/db.env.example  docker/env/db.env    # lalu isi MYSQL_PASSWORD, MYSQL_ROOT_PASSWORD

# 5. Jalankan (port publik 80)
echo APP_PORT=80 > .env
sudo docker compose up -d --build
sudo docker compose ps
```

### Hasil pengujian deployment

| No | Pengujian | Hasil |
|----|-----------|-------|
| 1 | SSH ke VM | Berhasil masuk ke host `jinggaameliaputri` sebagai `jingga` |
| 2 | Build dan start di VM | Image dibangun di VM; dimsum-db, dimsum-app, dimsum-web `healthy` |
| 3 | Akses lewat IP publik `http://70.153.139.134` | Dashboard tampil (0 pesanan, 4 menu) |
| 4 | Buat pesanan lewat IP publik | "Pelanggan Uji Azure": Mentai 2 + Udang 1 = Rp58.000, tersimpan |
| 5 | Cek MySQL di VM | Pesanan #1 ada di tabel `orders`; stok Mentai 40→38, Udang 40→39 |
| 6 | Network dan volume di VM | `dimsum_frontend`, `dimsum_backend`, volume `dimsum_mysql_data` |
| 7 | Persistensi di VM | `docker compose down` (container dan network terhapus, volume tetap), lalu `docker compose up -d`: pesanan #1 masih ada di MySQL dan di halaman `/pesanan` |

### Kendala dan solusi

1. **Port 80 di VM sudah dipakai container project lama (`parkirek-app`).** DimsumOrder awalnya dijalankan di port 8081 untuk pengujian internal. Atas persetujuan, container `parkirek-app` dan `parkirek-db` dihentikan dengan `docker stop` (tidak dihapus, dapat dijalankan lagi dengan `docker start`), lalu DimsumOrder dipindah ke port 80. Karena port 80 sudah diizinkan di NSG, aturan Azure tidak perlu diubah.
2. **Docker sudah terpasang** dari paket Ubuntu (`docker.io` 29.1.3, compose plugin 2.40.3), sehingga tidak perlu instalasi ulang.
