# Teduh Properti Rental Report

Aplikasi web untuk mencatat dan memantau laporan sewa bulanan properti Teduh Properti, studi kasus Teduh Properti Challenge (BuildWithAngga).

- **Demo:** https://teduh-properti-production.up.railway.app
- **Repository:** https://github.com/Syifaa4/Teduh-Properti

## Tampilan dashboard

<img width="770" height="539" alt="Screenshot 2026-12-31 192311" src="https://github.com/user-attachments/assets/887d9935-42f1-4e78-808a-fe01e77c14de" />

## Akun demo

| Email | Password |
|---|---|
| admin@teduh.test | password |

Akun ini hanya untuk demo dengan data contoh.

## Fitur

- Login dan logout. Percobaan login dibatasi 5 kali per menit, tanpa registrasi publik.
- Semua halaman selain login dilindungi middleware `auth`.
- Dashboard per bulan: sewa diterima, tunggakan, tingkat hunian, jumlah draft, rasio penagihan, dan ringkasan per properti.
- CRUD laporan sewa bulanan dengan konfirmasi sebelum hapus.
- Status laporan `draft` atau `final`.

## Aturan validasi (backend)

- Properti, bulan, unit terisi, sewa diterima, tunggakan, dan status wajib diisi.
- Bulan tidak boleh di masa depan.
- Unit terisi 0 sampai total unit properti.
- Nominal tidak boleh negatif.
- Satu properti hanya boleh punya satu laporan per bulan.

## Teknologi

Laravel 13, PHP 8.4, Blade, PostgreSQL (online), SQLite (lokal), Docker, Railway.

## Menjalankan dengan Docker

Perlu Git dan Docker Desktop.

```bash
git clone https://github.com/Syifaa4/Teduh-Properti.git
cd Teduh-Properti
cp .env.example .env
docker build -t teduh .
docker run --rm teduh php artisan key:generate --show
```

Salin hasil `base64:...` ke `APP_KEY` di file `.env`, lalu jalankan:

```bash
docker run --rm --init -p 8000:8000 --env-file .env -e DB_CONNECTION=sqlite -e DB_DATABASE=/tmp/db.sqlite teduh sh -c "touch /tmp/db.sqlite && php artisan migrate --force --seed && php artisan serve --host=0.0.0.0"
```

Buka http://localhost:8000. Data lokal ini kembali ke awal setiap container dijalankan ulang.

## Menjalankan tanpa Docker

Perlu PHP 8.4, Composer, dan ekstensi `pdo_sqlite`.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Jika diminta membuat file database SQLite, jawab **yes**.

## Migrate dan seed

```bash
php artisan migrate --seed
```

Seeder membuat 1 akun demo, 3 properti (Griya Bintaro 20 unit, Kos Margonda 36 kamar, Apartemen BSD 16 unit), dan contoh laporan Desember 2026. Seeder dilewati jika sudah ada user.

## Deploy ke Railway

1. Buat proyek dari repository ini dan tambahkan database PostgreSQL.
2. Isi variabel berikut pada service aplikasi:

```
APP_KEY=base64:...
APP_ENV=production
APP_DEBUG=false
DB_CONNECTION=pgsql
DB_URL=${{Postgres.DATABASE_URL}}
LOG_CHANNEL=stderr
PORT=8080
```

3. Deploy, lalu buat domain di **Settings → Networking** dengan port 8080.

## Route

| Method | URL | Fungsi |
|---|---|---|
| GET, POST | /login | Form dan proses login |
| POST | /logout | Keluar |
| GET | /dashboard | Ringkasan |
| resource | /reports | CRUD laporan sewa |

## Struktur data

- `properties`: name, city, total_units
- `rent_reports`: property_id, user_id, period_month, occupied_units, rent_collected, rent_outstanding, status, notes
- `users`: name, email, password

## Asumsi

- Pembayaran sebagian: sisanya dicatat sebagai tunggakan.
- Tunggakan dihitung per bulan, tidak diakumulasi.
- Laporan draft ikut dihitung di dashboard.
- Laporan final masih bisa diubah atau dihapus.
- Admin dan manajer memiliki hak akses yang sama.

## Di luar scope

Pembayaran online, portal pemilik properti, pengingat tagihan otomatis, CRUD properti, ekspor, dan filter daftar laporan.

## Catatan

Feature test khusus untuk login dan CRUD belum dibuat.
