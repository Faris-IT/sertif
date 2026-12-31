# Solusi Net Nusantara

Website company profile untuk penyedia layanan jaringan dan internet (studi kasus: **PT Solusi Net Nusantara**), lengkap dengan katalog, pengajuan layanan, dan panel admin.

## Fitur

**Pengunjung**
- Beranda, profil perusahaan, dan kontak
- Katalog produk dan layanan
- Artikel dan galeri
- Registrasi dan login

**Pelanggan**
- Mengajukan pemasangan layanan
- Melihat daftar dan status pengajuan sendiri

**Admin** (`/admin`)
- Kelola produk, layanan, artikel, galeri, dan pengajuan
- Dashboard statistik

## Screenshot

### Beranda
![Beranda](docs/screenshots/beranda.png)

### Daftar Layanan
![Daftar Layanan](docs/screenshots/layanan.png)

### Katalog Produk
![Katalog Produk](docs/screenshots/produk.png)

### Pengajuan Saya
![Pengajuan Saya](docs/screenshots/pengajuan.png)

### Dashboard Admin
![Dashboard Admin](docs/screenshots/admin-dashboard.png)

## Teknologi

- PHP 8.2+ dan Laravel 12
- Filament 5 (panel admin)
- Blade dan Bootstrap 5
- MySQL

## Instalasi

Butuh PHP 8.2+, Composer, dan MySQL.

```bash
git clone https://github.com/Faris-IT/solusinet-web.git
cd solusinet-web
composer install
cp .env.example .env
php artisan key:generate
```

Buat database `solusinet_db`, sesuaikan `DB_*` di `.env`, lalu:

```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Buka http://127.0.0.1:8000

## Akun Demo

Hanya untuk pengembangan lokal. Ganti sebelum dipakai di server publik.

| Peran | Email | Password |
|---|---|---|
| Admin | admin@gmail.com | 12345678 |
| Pengguna | user1@gmail.com | 12345678 |
