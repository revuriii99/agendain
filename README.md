<p align="center">
  <img src="docs/assets/logo.svg" width="160" alt="Agendain Logo" />
</p>

<p align="center">
  <img src="docs/assets/preview.svg" width="100%" alt="Agendain Web Application Preview" />
</p>

<h1 align="center">Agendain</h1>

<p align="center">
  Kelola Organisasi, Rancang Acara, dan Temukan Agenda Terbaik: platform manajemen organisasi, acara, tugas kepanitiaan, serta registrasi peserta berbasis web.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PLATFORM-WEB-4F46E5?style=for-the-badge&logo=googlechrome&logoColor=white" alt="Platform Web" />
  <img src="https://img.shields.io/badge/FRAMEWORK-LARAVEL%2012-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Framework Laravel 12" />
  <img src="https://img.shields.io/badge/STYLING-TAILWIND%20CSS%204-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="Styling Tailwind CSS 4" />
  <img src="https://img.shields.io/badge/DATABASE-MYSQL%20%2F%20SQLITE-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="Database MySQL / SQLite" />
</p>

---

## Table of contents

- [Project overview](#project-overview)
- [Key features](#key-features)
- [Technology stack](#technology-stack)
- [Project structure](#project-structure)
- [Team](#team)

## Project overview

| Item | Details |
| --- | --- |
| Application Type | Web Application (Monolith MVC) |
| Primary Platform | Cross-browser Web |
| Architecture | Laravel MVC (Model–View–Controller) |

**Agendain** adalah aplikasi web manajemen organisasi dan acara yang membantu organisasi kampus, komunitas, maupun panitia penyelenggara merencanakan kegiatan secara terstruktur sekaligus memudahkan peserta menemukan dan mendaftar ke berbagai acara, lewat alur kerja **Organize → Plan → Coordinate → Publish → Register**.

## Key features

| Feature | What the user can do |
| --- | --- |
| Organization Management | Membuat, melihat, memperbarui, dan menghapus data organisasi (nama, institusi, deskripsi) serta mendukung struktur keanggotaan organisasi. |
| Event Management | Mengelola acara milik organisasi secara penuh (CRUD) lengkap dengan judul, deskripsi, lokasi, jadwal mulai & selesai, batas registrasi, kapasitas, serta status publikasi (`draft` / `published`). |
| Task Management | Mengelola daftar tugas kepanitiaan untuk setiap acara, menugaskan anggota (`assignee`), menetapkan tenggat waktu (`due_date`), tingkat prioritas (`low`, `medium`, `high`), dan memantau status (`pending`, `in_progress`, `completed`). |
| Event Discovery | Menjelajahi daftar acara publik yang telah dipublikasikan (`published`) dan akan datang (`upcoming`), lengkap dengan informasi penyelenggara, jadwal, lokasi, dan kapasitas. |
| Event Registration | Mendaftar secara langsung ke acara pilihan dengan validasi otomatis terhadap tenggat registrasi, kuota kapasitas peserta, dan pencegahan pendaftaran ganda berdasarkan email. |

## Technology stack

| Category | Technology | Purpose |
| --- | --- | --- |
| Backend Framework | Laravel 12 (PHP ^8.2) | Framework utama berbasis arsitektur MVC untuk routing, validasi request, controller, dan logika bisnis |
| Frontend & Templating | Laravel Blade | Server-side templating engine untuk merender antarmuka halaman web secara dinamis |
| Styling | Tailwind CSS v4 | Utility-first CSS framework untuk membangun tampilan antarmuka yang modern dan konsisten |
| Asset Bundler | Vite 7 & Laravel Vite Plugin | Build tool modern untuk kompilasi aset frontend dan Hot Module Replacement (HMR) |
| Database & ORM | MySQL / SQLite & Eloquent ORM | Penyimpanan data relasional (organisasi, acara, tugas, registrasi) beserta manajemen skema migrasi |
| Testing & Tooling | PHPUnit 11, Axios, Composer & NPM | Pengujian otomatis aplikasi, utilitas HTTP client, serta manajemen dependensi backend dan frontend |

## Project structure

```text
agendain/
├── app/
│   ├── Http/
│   │   └── Controllers/               # Controller MVC (Organization, Event, Task, EventDiscovery)
│   ├── Models/                        # Eloquent Model & relasi tabel (User, Organization, Event, Task, Registration)
│   └── Providers/                     # Service provider pendaftaran layanan aplikasi
├── database/
│   ├── factories/                     # Factory generator data dummy untuk pengujian
│   ├── migrations/                    # Skema migrasi tabel relasional (organizations, events, tasks, registrations)
│   └── seeders/                       # Seeder inisialisasi data awal database
├── docs/
│   └── assets/                        # Aset visual dokumentasi (logo & preview aplikasi)
├── public/                            # Entry point publik (index.php, favicon, aset hasil build)
├── resources/
│   ├── css/                           # Stylesheet utama berbasis Tailwind CSS v4
│   ├── js/                            # Entry point JavaScript & konfigurasi Axios
│   └── views/
│       ├── discovery/                 # Tampilan katalog & detail registrasi acara publik
│       ├── events/                    # Tampilan CRUD manajemen acara
│       ├── organizations/             # Tampilan CRUD manajemen organisasi
│       ├── tasks/                     # Tampilan CRUD manajemen tugas kepanitiaan
│       └── welcome.blade.php          # Halaman beranda awal aplikasi
└── routes/
    ├── web.php                        # Definisi rute web utama (Organizations, Events, Tasks, Discovery)
    └── console.php                    # Definisi perintah Artisan konsol
```

## Team

| Name | Role | Responsibilities | Contact |
| --- | --- | --- | --- |
| Vincentius Revi Wileri (`revuriii99`) | Full-Stack Developer | Inisialisasi proyek Laravel, implementasi fitur Event Discovery, alur registrasi peserta, dan validasi kapasitas acara | [GitHub](https://github.com/revuriii99) |
| Nathanael David Raynandra | Full-Stack Developer | Implementasi manajemen organisasi, model keanggotaan (`OrganizationMember`), migrasi tabel, dan antarmuka organisasi | GitHub |
| `gnarap` | Full-Stack Developer | Implementasi manajemen acara (`EventController`), skema tabel acara, validasi jadwal & status publikasi, serta antarmuka acara | [GitHub](https://github.com/gnarap) |
| `Morpheus011` | Full-Stack Developer | Implementasi manajemen tugas kepanitiaan (`TaskController`), penugasan anggota, prioritas & status progres, serta antarmuka tugas | [GitHub](https://github.com/Morpheus011) |
