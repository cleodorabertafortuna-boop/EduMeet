<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Registration;
use App\Models\Seminar;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ===== Akun demo =====
        $admin = User::create([
            'name' => 'Admin EduMeet',
            'email' => 'admin@edumeet.test',
            'password' => 'Admin@EduMeet2026',
            'role' => 'admin',
            'phone' => '081200000001',
        ]);

        $peserta = User::create([
            'name' => 'Budi Santoso',
            'email' => 'peserta@edumeet.test',
            'password' => 'Peserta@2026',
            'role' => 'user',
            'phone' => '081200000002',
        ]);

        $extra = [];

        foreach ([
            'Siti Rahmawati',
            'Andi Pratama',
            'Dewi Lestari',
            'Rizky Maulana',
        ] as $i => $name) {
            $extra[] = User::create([
                'name' => $name,
                'email' => 'peserta' . ($i + 2) . '@edumeet.test',
                'password' => 'Peserta@2026',
                'role' => 'user',
                'phone' => '08120000010' . $i,
            ]);
        }

        // ===== Kategori =====
        $categories = [
            ['Teknologi', 'Pemrograman, AI, cloud, dan keamanan siber.'],
            ['Bisnis', 'Kewirausahaan, pemasaran, dan keuangan.'],
            ['Pendidikan', 'Metode belajar, riset, dan pengembangan karier.'],
            ['Kesehatan', 'Kesehatan fisik dan mental.'],
            ['Desain', 'UI/UX, grafis, dan industri kreatif.'],
        ];

        $cats = collect($categories)
            ->map(function ($category) {
                return Category::create([
                    'name' => $category[0],
                    'description' => $category[1],
                ]);
            })
            ->keyBy('name');

        // ===== Data seminar =====
        $data = [
            ['Teknologi', 'Membangun Aplikasi Web Modern dengan Laravel', 'Ir. Bagus Wicaksono, M.Kom', 7, 'Gedung Serbaguna Universitas, Surakarta', 100, 'open'],
            ['Teknologi', 'Pengantar Kecerdasan Buatan untuk Pemula', 'Dr. Anindya Putri', 14, 'Zoom Meeting (Online)', 200, 'open'],
            ['Bisnis', 'Strategi Memulai Startup dari Nol', 'Rendra Kusuma, MBA', 10, 'Co-Working Space Solo Hub', 40, 'open'],
            ['Desain', 'Workshop UI/UX Design dengan Figma', 'Nadia Paramita', 21, 'Lab Multimedia Lt. 3', 30, 'open'],
            ['Kesehatan', 'Menjaga Kesehatan Mental di Era Digital', 'dr. Maya Sari, Sp.KJ', 28, 'Aula Utama Kampus', 150, 'open'],
            ['Pendidikan', 'Teknik Menulis Karya Ilmiah dan Publikasi Jurnal', 'Prof. Hendra Gunawan', -14, 'Auditorium Perpustakaan', 80, 'finished'],
        ];

        $seminars = [];

        foreach ($data as [$cat, $title, $speaker, $days, $location, $quota, $status]) {
            $date = now()->addDays($days);

            $seminars[] = Seminar::create([
                'category_id' => $cats[$cat]->id,
                'admin_id' => $admin->id,
                'title' => $title,
                'slug' => Str::slug($title),
                'description' => "Ikuti seminar \"{$title}\" bersama {$speaker}. Anda akan mendapatkan materi praktis, sesi tanya jawab, networking dengan peserta lain, serta e-sertifikat bagi peserta yang hadir dan dinyatakan lulus verifikasi.\n\nMateri disusun secara bertahap sehingga cocok untuk pemula maupun yang sudah berpengalaman. Pastikan Anda mendaftar sebelum batas waktu pendaftaran berakhir dan menunggu verifikasi dari penyelenggara.",
                'speaker' => $speaker,
                'seminar_date' => $date->toDateString(),
                'start_time' => '09:00:00',
                'end_time' => '12:00:00',
                'location' => $location,
                'quota' => $quota,
                'registration_deadline' => $date->copy()
                    ->subDays(min(3, abs($days)))
                    ->toDateString(),
                'status' => $status,
            ]);
        }

        // ===== Pendaftaran contoh =====
        $makeRegistration = function (User $user, Seminar $seminar, string $status) {
            return Registration::create([
                'user_id' => $user->id,
                'seminar_id' => $seminar->id,
                'registration_code' => 'EDM-' . strtoupper(Str::random(8)),
                'status' => $status,
                'registration_date' => now()->subDays(rand(1, 5)),
            ]);
        };

        $makeRegistration($peserta, $seminars[0], 'accepted');
        $makeRegistration($peserta, $seminars[1], 'pending');
        $makeRegistration($peserta, $seminars[5], 'accepted');

        $makeRegistration($extra[0], $seminars[0], 'pending');
        $makeRegistration($extra[1], $seminars[0], 'accepted');
        $makeRegistration($extra[2], $seminars[1], 'rejected');
        $makeRegistration($extra[3], $seminars[2], 'pending');
        $makeRegistration($extra[0], $seminars[3], 'accepted');
    }
}
