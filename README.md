<p align="center">
  <img src="docs/assets/logo.svg" width="240" alt="Agendain Logo" />
</p>

<table>
  <tr>
    <td><img src="docs/assets/01-home.png" alt="Landing Page Agendain" width="100%" /></td>
    <td><img src="docs/assets/02-discover.png" alt="Jelajahi Acara" width="100%" /></td>
    <td><img src="docs/assets/03-event-detail.png" alt="Detail & Pendaftaran Acara" width="100%" /></td>
  </tr>
  <tr>
    <td><img src="docs/assets/04-dashboard.png" alt="Workspace Dashboard" width="100%" /></td>
    <td><img src="docs/assets/05-organizations.png" alt="Manajemen Organisasi" width="100%" /></td>
    <td><img src="docs/assets/06-tasks.png" alt="Papan Kanban Tugas Panitia" width="100%" /></td>
  </tr>
</table>

<h1 align="center">Agendain.</h1>

<p align="center">
  <strong>Plan together. Make it happen.</strong><br />
  Satu platform untuk organisasi kampus: kelola anggota, susun acara, bagi tugas panitia, dan terima pendaftaran peserta.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PLATFORM-WEB-172C46?style=for-the-badge&logo=googlechrome&logoColor=white" alt="Platform Web" />
  <img src="https://img.shields.io/badge/FRAMEWORK-LARAVEL%2012-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Framework Laravel 12" />
  <img src="https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.2+" />
  <img src="https://img.shields.io/badge/FRONTEND-BLADE%20%2B%20CSS%20%2B%20AJAX-3867E8?style=for-the-badge&logo=html5&logoColor=white" alt="Frontend Blade + CSS + AJAX" />
  <img src="https://img.shields.io/badge/DATABASE-MYSQL%20%2F%20SQLITE-19A783?style=for-the-badge&logo=mysql&logoColor=white" alt="Database MySQL / SQLite" />
</p>

---

## Table of contents

- [Project overview](#project-overview)
- [Application preview](#application-preview)
- [Key features](#key-features)
- [Technology stack](#technology-stack)
- [Project structure](#project-structure)
- [Team](#team)

## Project overview

| Item | Details |
| --- | --- |
| Application Type | Web Application (Modular Monolith MVC) |
| Primary Platform | Cross-browser Web (Public Discovery &amp; Workspace Sidebar) |
| Architecture | Laravel 12 MVC dengan Modular Route Splitting &amp; AJAX Fetch API |
| Course / Group | Pemrograman Aplikasi Web (PAW) · Kelompok 1 TI-D |

**Agendain.** adalah aplikasi web manajemen organisasi dan acara kampus yang menyatukan kebutuhan panitia dan peserta dalam satu platform. Mulai dari penemuan acara publik, pendaftaran peserta beserta *check-in* kehadiran, hingga pengelolaan organisasi, persetujuan keanggotaan, publikasi acara, dan koordinasi tugas panitia lewat papan Kanban—semuanya terhubung dalam alur **Discover → Register → Organize → Plan → Track → Check-in**.

## Application preview

| Alur Publik &amp; Peserta | Alur Workspace &amp; Panitia |
| :---: | :---: |
| ![Landing Page](docs/assets/01-home.png)<br />**1. Beranda (`/`):** Hero *"Plan together. Make it happen."* dan daftar acara mendatang. | ![Workspace Dashboard](docs/assets/04-dashboard.png)<br />**4. Workspace Dashboard (`/dashboard`):** Ringkasan organisasi, total acara, pendaftar, progres tugas, &amp; *Tugas Saya*. |
| ![Jelajahi Acara](docs/assets/02-discover.png)<br />**2. Jelajahi Acara (`/discover`):** Pencarian acara &amp; filter kategori (*Seminar, Workshop, Webinar, Lomba, Sosial, Lainnya*). | ![Organisasi](docs/assets/05-organizations.png)<br />**5. Organisasi (`/organizations`):** Daftar *Organisasi Saya*, pengajuan bergabung, persetujuan anggota, &amp; peran (`Owner`). |
| ![Detail Acara](docs/assets/03-event-detail.png)<br />**3. Detail &amp; Pendaftaran (`/discover/events/{event}`):** Info lengkap jadwal, lokasi, progress bar kuota, &amp; tombol *Daftar Sekarang*. | ![Tugas Panitia](docs/assets/06-tasks.png)<br />**6. Tugas Panitia (`/tasks`):** Papan Kanban (*To Do*, *In Progress*, *Selesai*), filter acara, &amp; progress bar keseluruhan via AJAX. |

## Key features

| Feature | What the user can do |
| --- | --- |
| Authentication | Mendaftar akun baru, login, dan logout dengan proteksi middleware `auth` / `guest` untuk memisahkan area publik dan workspace panitia. |
| Workspace Dashboard | Memantau statistik organisasi yang diikuti, total acara, acara mendatang yang dipublikasikan, total pendaftar, persentase progres tugas (*To Do*, *In Progress*, *Selesai*), serta daftar *Tugas Saya*. |
| Organization &amp; Membership | Membuat dan mengelola organisasi, mengajukan permintaan bergabung (`join`), menyetujui atau menolak calon anggota (`approve` / `reject`), serta mengatur peran (`role`) anggota organisasi. |
| Event Management | Mengelola acara secara lengkap (CRUD) dengan kategori (*Seminar, Workshop, Webinar, Lomba, Sosial, Lainnya*), unggah poster acara, lokasi, jadwal mulai &amp; selesai, batas pendaftaran, kapasitas, serta status publikasi (`draft` / `published`). |
| Task Management &amp; Kanban | Membagi tugas kepanitiaan untuk tiap acara, menetapkan penanggung jawab (`assignee`), prioritas, tenggat waktu, filter *Tugas Saya*, serta memperbarui status kartu secara real-time via AJAX (`PATCH /tasks/{task}/status`). |
| Event Discovery | Menjelajahi dan mencari katalog acara kampus yang telah dipublikasikan tanpa perlu login, lengkap dengan filter kategori, sisa kursi, dan detail penyelenggara. |
| Registration &amp; Attendance | Mendaftar dan membatalkan pendaftaran acara, memantau halaman *Pendaftaran Saya*, serta halaman manajemen peserta bagi panitia lengkap dengan fitur *check-in* kehadiran peserta. |

## Technology stack

| Category | Technology | Purpose |
| --- | --- | --- |
| Backend Framework | Laravel 12 (PHP ^8.2) | Framework utama berbasis arsitektur MVC dengan pemisahan file route per modul (`auth`, `organizations`, `events`, `tasks`, `registrations`) |
| Frontend &amp; Templating | Laravel Blade | Server-side templating engine dengan shared layout workspace sidebar (`layouts/app`) dan layout publik (`layouts/public`) |
| Styling &amp; Design System | Custom CSS Design System (`public/css/app.css`) | Palet warna Deep Navy (`#172C46`), Royal Blue (`#3867E8`), Off White (`#F4F6FA`), dan Success Green (`#19A783`) berbasis CSS Variables |
| Client Interactivity | Vanilla JavaScript (Fetch API) | Helper AJAX `sendJson()` dengan CSRF token dan notifikasi Toast (`public/js/app.js`) untuk Kanban dan aksi dinamis |
| Database &amp; ORM | MySQL / SQLite &amp; Eloquent ORM | Penyimpanan data relasional (users, organizations, members, events, tasks, registrations &amp; attendance) beserta migrasi skema |
| Build &amp; Testing Tooling | Vite 7, Tailwind CSS v4, PHPUnit 11, Composer | Asset bundling, pengujian otomatis aplikasi, dan manajemen dependensi backend &amp; frontend |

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
│   └── assets/                        # Aset visual dokumentasi (logo.svg & screenshot 01-home s/d 06-tasks)
├── public/
│   ├── css/app.css                    # Design system & stylesheet utama Agendain
│   ├── js/app.js                      # Helper AJAX Fetch API & notifikasi Toast
│   ├── favicon.svg                    # Ikon tab browser Agendain
│   └── index.php                      # Entry point publik aplikasi Laravel
├── resources/
│   └── views/
│       ├── auth/                      # Halaman login & registrasi akun
│       ├── dashboard/                 # Tampilan ringkasan dashboard workspace & partials
│       ├── discovery/                 # Katalog publik & detail pendaftaran acara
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
