<p align="center">
  <img src="docs/assets/logo.svg" width="240" alt="Agendain Logo" />
</p>

<p align="center">
  <img src="docs/assets/dashboard.png" width="100%" alt="Agendain Dashboard Preview" />
</p>

<h1 align="center">Agendain.</h1>

<p align="center">
  Kelola Organisasi, Rancang Acara, Pantau Tugas Panitia, dan Temukan Agenda Terbaik: platform manajemen organisasi, acara, papan Kanban tugas, serta registrasi &amp; kehadiran peserta berbasis web.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PLATFORM-WEB-172C46?style=for-the-badge&logo=googlechrome&logoColor=white" alt="Platform Web" />
  <img src="https://img.shields.io/badge/FRAMEWORK-LARAVEL%2012-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Framework Laravel 12" />
  <img src="https://img.shields.io/badge/FRONTEND-BLADE%20%2B%20CSS%20%2B%20AJAX-3867E8?style=for-the-badge&logo=html5&logoColor=white" alt="Frontend Blade + CSS + AJAX" />
  <img src="https://img.shields.io/badge/DATABASE-MYSQL%20%2F%20SQLITE-19A783?style=for-the-badge&logo=mysql&logoColor=white" alt="Database MySQL / SQLite" />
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
| Application Type | Web Application (Modular Monolith MVC) |
| Primary Platform | Cross-browser Web (Workspace Sidebar &amp; Public Discovery) |
| Architecture | Laravel 12 MVC dengan Modular Route Splitting &amp; AJAX Fetch API |

**Agendain.** adalah aplikasi web manajemen organisasi dan acara terintegrasi yang membantu organisasi kampus, komunitas, maupun panitia penyelenggara mengelola keanggotaan, menyusun acara, memantau progres tugas panitia secara interaktif, hingga mengatur pendaftaran dan check-in peserta—semuanya dalam satu alur kerja **Auth → Organize → Plan → Track → Discover → Register &amp; Check-in**.

## Key features

| Feature | What the user can do |
| --- | --- |
| Authentication | Mendaftar akun baru, login, dan logout dengan proteksi middleware `auth` / `guest` untuk memisahkan area publik dan workspace. |
| Workspace Dashboard | Melihat ringkasan statistik organisasi yang diikuti, total acara, acara mendatang yang dipublikasikan, total pendaftar, progres tugas (persentase &amp; breakdown status), serta daftar *Tugas Saya*. |
| Organization &amp; Membership | Membuat dan mengelola organisasi, mengajukan permintaan bergabung (`join`), menyetujui/menolak anggota (`approve` / `reject`), serta mengatur peran (`role`) anggota organisasi. |
| Event Management | Mengelola acara secara penuh (CRUD) lengkap dengan kategori, unggah poster acara, lokasi, jadwal mulai &amp; selesai, batas registrasi, kapasitas, serta pergantian status publikasi (`draft` / `published`). |
| Task Management &amp; Kanban | Mengelola tugas kepanitiaan untuk tiap acara, menetapkan penanggung jawab (`assignee`), prioritas, tenggat waktu, serta memperbarui status tugas secara real-time melalui papan Kanban berbasis AJAX (`PATCH /tasks/{task}/status`). |
| Event Discovery | Menjelajahi dan mencari katalog acara publik yang telah dipublikasikan tanpa perlu login, lengkap dengan detail penyelenggara, kategori, jadwal, lokasi, dan informasi kuota. |
| Registration &amp; Attendance | Mendaftar dan membatalkan pendaftaran acara, melihat daftar *Pendaftaran Saya*, serta halaman manajemen peserta bagi panitia lengkap dengan fitur *check-in* kehadiran peserta. |

## Technology stack

| Category | Technology | Purpose |
| --- | --- | --- |
| Backend Framework | Laravel 12 (PHP ^8.2) | Framework utama berbasis MVC dengan modular route files (`auth`, `organizations`, `events`, `tasks`, `registrations`) |
| Frontend &amp; Templating | Laravel Blade | Server-side templating engine dengan shared layout workspace sidebar &amp; halaman publik |
| Styling &amp; Design System | Custom CSS Design System (`public/css/app.css`) | Palet warna Deep Navy (`#172C46`), Royal Blue (`#3867E8`), Off White (`#F4F6FA`), dan Success Green (`#19A783`) berbasis CSS Variables |
| Client Interactivity | Vanilla JavaScript (Fetch API) | Helper AJAX `sendJson()` dengan CSRF token dan notifikasi Toast (`public/js/app.js`) untuk Kanban &amp; aksi dinamis |
| Database &amp; ORM | MySQL / SQLite &amp; Eloquent ORM | Penyimpanan data relasional (users, organizations, members, events, tasks, registrations &amp; attendance) dengan migrasi terstruktur |
| Build &amp; Testing Tooling | Vite 7, Tailwind CSS v4, PHPUnit 11, Composer | Asset bundling, pengujian otomatis aplikasi, dan manajemen dependensi |

## Project structure

```text
agendain/
├── app/
│   ├── Http/
│   │   └── Controllers/               # Auth, Dashboard, Organization, Membership, Event, Task, EventDiscovery, Registration
│   ├── Models/                        # Eloquent Model (User, Organization, OrganizationMember, Event, Task, EventRegistration)
│   └── Providers/                     # Service provider pendaftaran layanan aplikasi
├── database/
│   ├── factories/                     # Factory generator data dummy untuk pengujian
│   ├── migrations/                    # Skema migrasi tabel relasional (organisasi, anggota, acara + kategori, tugas, registrasi + kehadiran)
│   └── seeders/                       # Seeder inisialisasi data awal database
├── docs/
│   └── assets/                        # Aset visual dokumentasi (logo.svg & dashboard.png)
├── public/
│   ├── css/app.css                    # Design system & stylesheet utama Agendain
│   ├── js/app.js                      # Helper AJAX Fetch API & notifikasi Toast
│   └── index.php                      # Entry point publik aplikasi Laravel
├── resources/
│   └── views/
│       ├── auth/                      # Halaman login & registrasi akun
│       ├── dashboard/                 # Tampilan ringkasan dashboard workspace & partials
│       ├── discovery/                 # Katalog publik & detail acara untuk peserta
│       ├── events/                    # CRUD manajemen acara, poster, & kategori
│       ├── layouts/                   # Shared layout workspace (sidebar) & layout publik
│       ├── organizations/             # CRUD organisasi & pengelolaan keanggotaan
│       ├── registrations/             # Halaman Pendaftaran Saya & daftar peserta/check-in
│       ├── tasks/                     # CRUD tugas kepanitiaan & papan Kanban
│       └── home.blade.php             # Halaman beranda utama aplikasi
└── routes/
    ├── web.php                        # Entry point route yang memuat seluruh file route modular
    ├── auth.php                       # Rute autentikasi (login, register, logout)
    ├── organizations.php              # Rute organisasi & persetujuan/role keanggotaan
    ├── events.php                     # Rute dashboard, CRUD acara, & status publikasi
    ├── tasks.php                      # Rute CRUD tugas & endpoint AJAX status Kanban
    └── registrations.php              # Rute discovery publik, registrasi, pembatalan, & check-in peserta
```

## Team

| Name | Role | Responsibilities | NIM |
| --- | --- | --- | --- |
| Vincentius Revi Wileri (`revuriii99`) | Full-Stack Developer | Inisialisasi proyek, fitur Event Discovery &amp; pencarian, registrasi &amp; pembatalan peserta, daftar peserta &amp; check-in kehadiran, serta layout UI utama (`routes/registrations.php`) | `255150707111034` |
| Nathanael David Raynandra (`nael10z`) | Full-Stack Developer | Implementasi autentikasi pengguna (login, register, logout), manajemen organisasi, dan alur keanggotaan (`join`, `approve`, `reject`, `role`) (`routes/auth.php`, `routes/organizations.php`) | `255150700111048` |
| Nara (`gnarap`) | Full-Stack Developer | Implementasi manajemen acara (CRUD, kategori, unggah poster, status publikasi) dan halaman Dashboard ringkasan workspace (`routes/events.php`) | `255150701111019` |
| Qois (`Morpheus011`) | Full-Stack Developer | Implementasi manajemen tugas panitia, penugasan anggota, papan Kanban interaktif berbasis AJAX, dan ringkasan progres tugas (`routes/tasks.php`) | `255150700111048` |
