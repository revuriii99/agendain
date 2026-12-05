# Agendain

Platform manajemen organisasi dan acara untuk komunitas universitas.

Agendain menghubungkan pengelolaan internal organisasi dengan penemuan dan pendaftaran acara secara publik dalam satu aplikasi terpadu.

## Tech Stack

- **Backend:** Laravel 12, PHP 8.2+
- **Frontend:** Blade, Tailwind CSS
- **Database:** MySQL
- **Version Control:** Git & GitHub

## Fitur

- Autentikasi (register, login, logout)
- Manajemen organisasi & keanggotaan (request, approve, reject)
- Manajemen acara (buat, edit, publish, upload poster)
- Manajemen tugas panitia (assignment, prioritas, update status via AJAX)
- Penemuan acara publik (search & filter)
- Pendaftaran & pembatalan acara
- Daftar peserta & check-in kehadiran
- Dashboard ringkasan

## Instalasi

```bash
git clone https://github.com/revuriii99/agendain.git
cd agendain
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
```

Konfigurasi database di `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=agendain
DB_USERNAME=root
DB_PASSWORD=
```

Lalu jalankan:

```bash
php artisan migrate
php artisan storage:link
php artisan serve
```

Buka `http://localhost:8000` di browser.

## Tim

| Nama | NIM | Branch | Fitur |
|------|-----|--------|-------|
| Nathanael David Raynandra | 255150700111048 | Nael | Autentikasi, Manajemen Organisasi & Keanggotaan |
| Gregorius Nara Pramudita | 255150701111019 | Nara | Manajemen Acara, Dashboard |
| Qois Ahmad | 255150700111028 | Qois | Manajemen Tugas & Progres |
| Vincentius Revi Wileri | 255150707111034 | Revi | Penemuan Acara, Pendaftaran, Kehadiran |

## Mata Kuliah

Pengembangan Aplikasi Web (PAW) — Teknologi Informasi D, FILKOM Universitas Brawijaya
