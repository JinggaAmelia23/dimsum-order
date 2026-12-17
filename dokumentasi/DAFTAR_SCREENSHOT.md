# Daftar Screenshot DimsumOrder

Semua screenshot diambil langsung dari laptop (jendela PowerShell/aplikasi asli), tidak dibuat ulang atau dimanipulasi.
Status: **Ada** = file sudah tersedia, **Belum** = belum diambil, **Manual** = diambil sendiri dengan Win+Shift+S.

| No | File | Deskripsi | Status |
|----|------|-----------|--------|
| 1 | 01-persiapan/01-pemeriksaan-php.png | `php -v` dan lokasi PHP (XAMPP), PHP 8.2.12 | Ada |
| 2 | 01-persiapan/02-pemeriksaan-composer.png | `composer --version`, Composer 2.10.3 | Ada |
| 3 | 01-persiapan/03-pemeriksaan-node-npm-git-vscode.png | Versi Node.js, NPM, Git, VS Code | Ada |
| 4 | 01-persiapan/04-pemeriksaan-docker.png | Versi Docker, Docker Compose, status engine | Ada |
| 5 | 01-persiapan/05-pembuatan-project-laravel.png | Log `composer create-project` dan `php artisan --version` (Laravel 12.77.0) | Ada |
| 6 | 01-persiapan/06-struktur-folder-project.png | Struktur folder awal project dimsum-order | Ada |
| 7 | 02-pembuatan-aplikasi/01-file-aplikasi-dan-route.png | Daftar file model, controller, migration, seeder, view dan `route:list` | Ada |
| 8 | 02-pembuatan-aplikasi/02-dashboard-dimsumorder.png | Tampilan dashboard di browser | Ada (jendela Microsoft Edge) |
| 9 | 02-pembuatan-aplikasi/03-menu-dimsum.png | Tampilan menu dimsum di browser | Ada (jendela Microsoft Edge) |
| 10 | 02-pembuatan-aplikasi/04-form-pemesanan.png | Form pemesanan dengan total otomatis | Ada (jendela Microsoft Edge) |
| 11 | 02-pembuatan-aplikasi/05-pesanan-tersimpan.png | Detail pesanan dengan pesan "Pesanan berhasil disimpan" | Ada (jendela Microsoft Edge) |
| 12 | 02-pembuatan-aplikasi/06-data-pesanan.png | Halaman Data Pesanan | Ada (jendela Microsoft Edge) |
| 13 | 03-database/01-struktur-database-tabel-menus.png | Versi MySQL 8.4.13, daftar tabel, struktur tabel menus | Ada |
| 14 | 03-database/02-struktur-tabel-orders-order-items.png | Struktur tabel orders dan order_items | Ada |
| 15 | 03-database/03-migration-status.png | `php artisan migrate:status`, semua migration Ran | Ada |
| 16 | 03-database/04-data-pesanan-tersimpan.png | Isi tabel menus (stok berkurang), orders, dan order_items di MySQL | Ada |
| 17 | 04-dockerfile/01-dockerfile.png | Dockerfile dibuka di VS Code | Ada |
| 18 | 04-dockerfile/02-dockerfile-bagian-1.png | Isi Dockerfile baris 1–36 | Ada |
| 19 | 04-dockerfile/03-dockerfile-bagian-2-dan-php-ini.png | Isi Dockerfile baris 37–45 dan php.ini | Ada |
| 20 | 04-dockerfile/04-entrypoint.png | Script entrypoint container aplikasi | Ada |
| 21 | 04-dockerfile/05-dockerignore.png | Isi .dockerignore | Ada |
| 22 | 05-docker-compose/01-docker-compose-bagian-1.png | docker-compose.yaml service db dan app | Ada |
| 23 | 05-docker-compose/02-docker-compose-bagian-2.png | docker-compose.yaml service web, networks, volumes | Ada |
| 24 | 05-docker-compose/03-konfigurasi-nginx-bagian-1.png | Konfigurasi Nginx default.conf | Ada |
| 25 | 05-docker-compose/04-konfigurasi-nginx-bagian-2-dan-dockerfile-nginx.png | Akhir default.conf dan Dockerfile Nginx | Ada |
| 26 | 05-docker-compose/05-contoh-environment-variable.png | Contoh environment variable (tanpa password) | Ada |
| 27 | 06-pengujian-docker/01-docker-compose-up-proses.png | `docker compose up -d` pertama (network & volume dibuat, db healthy) | Ada |
| 28 | 06-pengujian-docker/02-docker-compose-up-selesai-dan-docker-ps.png | `docker compose up -d` selesai dan `docker ps` | Ada |
| 29 | 06-pengujian-docker/03-docker-compose-ps.png | `docker compose ps` | Ada |
| 30 | 06-pengujian-docker/04-docker-compose-logs.png | `docker compose logs` db, app, web | Ada |
| 31 | 06-pengujian-docker/05-status-healthcheck.png | Status healthcheck ketiga container | Ada |
| 32 | 06-pengujian-docker/06-pengujian-penyimpanan-data-mysql.png | Pesanan dari browser tersimpan di MySQL container | Ada |
| 33 | 06-pengujian-docker/07-docker-network.png | Network frontend/backend dan uji isolasi | Ada |
| 34 | 06-pengujian-docker/08-docker-volume.png | Named volume dimsum_mysql_data | Ada |
| 35 | 06-pengujian-docker/09-pengujian-restart-container-app.png | Restart container app, data tetap ada | Ada |
| 36 | 06-pengujian-docker/10-pengujian-persistensi-recreate.png | `down` + `up -d` tanpa hapus volume, data tetap ada | Ada |
| 37 | 07-azure/01-azure-vm-running.png | Azure Portal, halaman Overview VM status Running | Ada (diambil Jingga dari Edge; URL, email, dan Subscription ID disensor) |
| 38 | 07-azure/02-azure-portal-koneksi-ssh.png | Azure Portal halaman Connect: IP publik, port 22 accessible (email & ID subscription dipotong) | Ada |
| 39 | 07-azure/03-koneksi-ssh.png | SSH dari laptop ke VM | Ada |
| 40 | 07-azure/04-docker-di-vm.png | Versi Docker dan Compose di VM, service aktif | Ada |
| 41 | 08-pengujian-deployment/01-source-code-di-vm.png | Source code hasil clone GitHub dan file env (izin 600) | Ada |
| 42 | 08-pengujian-deployment/02-docker-compose-up-di-vm.png | `docker compose up -d` di VM, semua healthy | Ada |
| 43 | 08-pengujian-deployment/03-aplikasi-via-ip-publik-dashboard.png | Dashboard dibuka lewat http://70.153.139.134 | Ada |
| 44 | 08-pengujian-deployment/04-form-pemesanan-via-ip-publik.png | Form pemesanan lewat IP publik (total Rp58.000) | Ada |
| 45 | 08-pengujian-deployment/05-pesanan-tersimpan-via-ip-publik.png | Pesanan berhasil disimpan lewat IP publik | Ada |
| 46 | 08-pengujian-deployment/06-container-network-volume-di-vm.png | Container, network, volume di VM (web di port 80) | Ada |
| 47 | 08-pengujian-deployment/07-data-tersimpan-di-mysql-vm.png | Data pesanan dan stok di MySQL VM | Ada |
| 48 | 08-pengujian-deployment/08-persistensi-vm-1-compose-down.png | `docker compose down`, volume tetap ada | Ada |
| 49 | 08-pengujian-deployment/09-persistensi-vm-2-compose-up-data-tetap-ada.png | `docker compose up -d`, data pesanan masih ada | Ada |
