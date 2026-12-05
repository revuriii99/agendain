<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Organization;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Data demo untuk pengujian dan presentasi.
     * Semua akun memakai password: password
     */
    public function run(): void
    {
        $owner = User::create(['name' => 'Rina Pratiwi', 'email' => 'owner@agendain.test', 'password' => 'password']);
        $panitia = User::create(['name' => 'Budi Santoso', 'email' => 'panitia@agendain.test', 'password' => 'password']);
        $mahasiswa = User::create(['name' => 'Sari Wulandari', 'email' => 'mahasiswa@agendain.test', 'password' => 'password']);
        $pemohon = User::create(['name' => 'Dimas Saputra', 'email' => 'pemohon@agendain.test', 'password' => 'password']);

        // Organisasi utama: owner, satu admin, satu permintaan menunggu.
        $techCommunity = Organization::create([
            'created_by' => $owner->id,
            'name' => 'FILKOM Tech Community',
            'institution' => 'Universitas Brawijaya',
            'description' => 'Komunitas mahasiswa FILKOM yang berfokus pada teknologi, pengembangan perangkat lunak, dan berbagi ilmu.',
        ]);
        $techCommunity->members()->createMany([
            ['user_id' => $owner->id, 'role' => 'owner', 'status' => 'approved', 'approved_at' => now()],
            ['user_id' => $panitia->id, 'role' => 'admin', 'status' => 'approved', 'approved_at' => now()],
            ['user_id' => $pemohon->id, 'role' => 'member', 'status' => 'pending'],
        ]);

        $bem = Organization::create([
            'created_by' => $panitia->id,
            'name' => 'BEM FILKOM',
            'institution' => 'Universitas Brawijaya',
            'description' => 'Badan Eksekutif Mahasiswa Fakultas Ilmu Komputer.',
        ]);
        $bem->members()->create(['user_id' => $panitia->id, 'role' => 'owner', 'status' => 'approved', 'approved_at' => now()]);

        $seminar = Event::create([
            'organization_id' => $techCommunity->id,
            'created_by' => $owner->id,
            'title' => 'Technology Innovation Seminar',
            'category' => 'Seminar',
            'description' => "Seminar tentang tren teknologi terbaru dan peluang karier di industri digital.\nTerbuka untuk seluruh mahasiswa.",
            'location' => 'Auditorium Gedung F FILKOM',
            'starts_at' => now()->addDays(12)->setTime(9, 0),
            'ends_at' => now()->addDays(12)->setTime(12, 0),
            'registration_deadline_at' => now()->addDays(10)->setTime(23, 59),
            'capacity' => 100,
            'status' => 'published',
        ]);

        $workshop = Event::create([
            'organization_id' => $techCommunity->id,
            'created_by' => $owner->id,
            'title' => 'Workshop Laravel untuk Pemula',
            'category' => 'Workshop',
            'description' => 'Belajar membangun aplikasi web dengan Laravel dari nol. Peserta membawa laptop masing-masing.',
            'location' => 'Lab Pemrograman 1',
            'starts_at' => now()->addDays(5)->setTime(13, 0),
            'ends_at' => now()->addDays(5)->setTime(16, 0),
            'capacity' => 3,
            'status' => 'published',
        ]);

        Event::create([
            'organization_id' => $bem->id,
            'created_by' => $panitia->id,
            'title' => 'Bakti Sosial FILKOM 2026',
            'category' => 'Sosial',
            'description' => 'Kegiatan berbagi bersama masyarakat sekitar kampus.',
            'location' => 'Desa Sumbersekar, Malang',
            'starts_at' => now()->addDays(20)->setTime(7, 0),
            'ends_at' => now()->addDays(20)->setTime(15, 0),
            'status' => 'published',
        ]);

        Event::create([
            'organization_id' => $techCommunity->id,
            'created_by' => $owner->id,
            'title' => 'Lomba UI/UX Design 2026',
            'category' => 'Lomba',
            'location' => 'Online',
            'starts_at' => now()->addDays(30)->setTime(8, 0),
            'ends_at' => now()->addDays(31)->setTime(17, 0),
            'status' => 'draft',
        ]);

        Event::create([
            'organization_id' => $techCommunity->id,
            'created_by' => $owner->id,
            'title' => 'Webinar Karier di Bidang Data',
            'category' => 'Webinar',
            'location' => 'Zoom Meeting',
            'starts_at' => now()->subDays(7)->setTime(19, 0),
            'ends_at' => now()->subDays(7)->setTime(21, 0),
            'status' => 'completed',
        ]);

        $tasks = [
            ['title' => 'Konfirmasi pembicara', 'assigned_to' => $panitia->id, 'priority' => 'high', 'status' => 'completed', 'due_date' => now()->addDays(2)],
            ['title' => 'Booking auditorium', 'assigned_to' => $owner->id, 'priority' => 'high', 'status' => 'in_progress', 'due_date' => now()->addDays(4)],
            ['title' => 'Desain poster dan feed Instagram', 'assigned_to' => $panitia->id, 'priority' => 'medium', 'status' => 'in_progress', 'due_date' => now()->addDays(3)],
            ['title' => 'Siapkan konsumsi peserta', 'assigned_to' => $panitia->id, 'priority' => 'medium', 'status' => 'pending', 'due_date' => now()->addDays(9)],
            ['title' => 'Dokumentasi acara', 'assigned_to' => null, 'priority' => 'low', 'status' => 'pending', 'due_date' => null],
        ];
        foreach ($tasks as $task) {
            Task::create($task + ['event_id' => $seminar->id, 'created_by' => $owner->id]);
        }
        Task::create(['event_id' => $workshop->id, 'created_by' => $owner->id, 'assigned_to' => $owner->id,
            'title' => 'Siapkan modul praktikum', 'priority' => 'high', 'status' => 'pending', 'due_date' => now()->addDays(3)]);

        // Pendaftar contoh.
        foreach ([$mahasiswa, $pemohon] as $user) {
            $seminar->registrations()->create([
                'user_id' => $user->id, 'participant_name' => $user->name, 'email' => $user->email,
                'status' => 'registered', 'registered_at' => now(),
            ]);
        }
        $workshop->registrations()->create([
            'user_id' => $pemohon->id, 'participant_name' => $pemohon->name, 'email' => $pemohon->email,
            'status' => 'registered', 'registered_at' => now(),
        ]);
    }
}
