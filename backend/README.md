# Aplikasi Peminjaman Alat
    Aplikasi berbasis web untuk mengelola peminjaman dan pengembalian alat. Aplikasi ini memiliki tiga role pengguna, yaitu Admin, Petugas, dan Peminjam.

## 1. Persiapan

Pastikan sudah menginstal:

- Ubuntu melalui WSL 2.
- Docker Desktop.
- Visual Studio Code.
- Git.
- Composer.
- Node.js dan NPM.

### Konfigurasi Docker

1. Buka Docker Desktop.
2. Masuk ke **Settings → Resources → WSL Integration**.
3. Aktifkan **Enable integration with my default WSL distro**.
4. Aktifkan integrasi untuk **Ubuntu**.
5. Klik Apply & Restart.

## 2. Membuat Folder Proyek

Buat folder `Projek` di direktori \\wsl.localhost\Ubuntu\home\$user$

## 3. Membuka Proyek di Visual Studio Code

1. Buka Visual Studio Code.
2. Tekan `Ctrl + Shift + P`.
3. Cari dan pilih **WSL: Connect to WSL using Distro**.
4. Pilih Ubuntu.
5. Buka folder `/home/rpsa/Projek`.

Pastikan VS Code sudah terhubung dengan Ubuntu, bukan menggunakan direktori Windows.

## 4. Clone Repository

Jalankan perintah berikut di terminal VS Code:

```bash
git clone https://github.com/Azkk4/aplikasi-peminjaman-alat.git
```

Masuk ke direktori proyek:

```bash
cd aplikasi-peminjaman-alat
```

## 5. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`:

```bash
cp .env.example .env
```

Buka file `.env`, kemudian sesuaikan konfigurasi aplikasi dan database berdasarkan konfigurasi pada `docker-compose.yml`.

Contoh konfigurasi:

```env
APP_NAME=Stockly
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=mysql-server
DB_PORT=3306
DB_DATABASE=API_ujikom
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=file
```

**Catatan:** Sesuaikan `DB_HOST`, nama database, username, dan password dengan konfigurasi Docker yang digunakan.

## 6. Menjalankan Docker

Pastikan berada di direktori utama proyek dan composer sudah terinstall pada cmd, kemudian jalankan:

```bash
docker compose up
```

Pastikan container aplikasi dan database sudah berjalan.

## 7. Install Dependency Composer

Jika folder `vendor` belum tersedia, jalankan:

```bash
composer install
```

Jika Composer tidak tersedia di Ubuntu atau ingin menggunakan Composer di dalam container, gunakan:

```bash
docker compose run app-laravel composer install
```

## 8. Generate Application Key

Jalankan perintah berikut untuk membuat APP_KEY:

```bash
docker exec -it <service-aplikasi> php artisan key:generate
```

## 9. Migrasi dan Seeding Database

Jalankan perintah berikut untuk membuat ulang seluruh tabel database sekaligus mengisi data awal:

```bash
docker exec -it <service-aplikasi> php artisan migrate:fresh --seed
```

**Perhatian:** Perintah `migrate:fresh` akan menghapus seluruh tabel beserta data sebelumnya, kemudian membuatnya kembali.

## 10. Install dan Build Frontend

Pastikan Node.js dan NPM sudah terpasang.

Periksa versi:

```bash
node -v
npm -v
```

Masuk ke direktori proyek jika belum berada di sana, kemudian jalankan:

```bash
npm install
npm run build
```

```bash
sudo apt update
sudo apt install nodejs npm -y

sudo apt update
sudo apt install curl -y

curl -o- https://raw.githubusercontent.com/nvm-sh/nvm/v0.40.3/install.sh | bash

source ~/.bashrc

nvm install 22
nvm use 22

node -v
npm -v
which node

sudo chown -R $USER:$USER /nama_folder/
```

Perintah tersebut digunakan untuk memasang dependency frontend dan menghasilkan file build Vite.

## 11. Menjalankan Aplikasi

Jika seluruh proses instalasi berhasil, pastikan container tetap berjalan:

```bash
docker compose up -d
```

Buka aplikasi melalui browser:

**http://localhost:8000**

## 12. Akun Login

Gunakan akun berikut untuk mencoba aplikasi setelah database berhasil di-seed.

| Role | Email | Password |
|---|---|---|
| Admin | admin@gmail.com | password123 |
| Petugas | petugas@gmail.com | password123 |
| Peminjam | rian@gmail.com | password123 |

## 13. Troubleshooting

### A. Error `vendor/autoload.php` atau Composer

Biasanya terjadi karena dependency Laravel belum terpasang atau folder `vendor` belum tersedia.

Solusi:

```bash
composer install
```

Jika Composer dijalankan melalui container:

```bash
docker exec -it <service-aplikasi> composer install
```

Jika masih bermasalah, coba:

```bash
composer dump-autoload
```

Kemudian jalankan kembali container aplikasi.

### B. Error `Vite manifest not found`

Terjadi karena file hasil build frontend belum tersedia.

Solusi:

```bash
npm install
npm run build
```

Pastikan file berikut sudah terbentuk:

```text
public/build/manifest.json
```

### C. Error Node.js atau NPM

Periksa instalasi Node.js dan NPM:

```bash
node -v
npm -v
```

Jika belum tersedia, instal Node.js beserta NPM pada Ubuntu, kemudian buka kembali terminal.

Jika dependency NPM bermasalah, coba:

```bash
rm -rf node_modules
npm install
npm run build
```

### D. Error APP_KEY

Jika muncul pesan `No application encryption key has been specified`, jalankan:

```bash
docker exec -it <service-aplikasi> php artisan key:generate
```

### E. Error Database Connection

Pastikan container database sudah berjalan:

```bash
docker compose ps
```

Periksa kembali konfigurasi database pada `.env`, terutama `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`.

Jika sudah diperbaiki, bersihkan konfigurasi cache:

```bash
docker exec -it <service-aplikasi> php artisan config:clear
```

### F. Container Tidak Berjalan

Periksa log container:

```bash
docker compose logs -f
```

Untuk menjalankan ulang container:

```bash
docker compose up -d
```

---

## 14. Perintah Penting Docker

| Perintah | Fungsi |
|---|---|
| `docker compose up -d` | Menjalankan container |
| `docker compose down` | Menghentikan dan menghapus container |
| `docker compose ps` | Melihat status container |
| `docker compose logs -f` | Melihat log container |
| `docker compose up -d --build` | Build ulang dan menjalankan container |
| `docker compose config --services` | Melihat nama service Docker |

---
