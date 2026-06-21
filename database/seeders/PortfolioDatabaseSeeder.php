<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\Certificate;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\SkillCategory;
use App\Models\SocialLink;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PortfolioDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'is_active' => true,
                'force_password_change' => true,
                'email_verified_at' => now(),
            ]
        );

        Profile::query()->updateOrCreate(
            ['user_id' => $admin->id],
            [
                'full_name' => 'Ridho Setiawan',
                'professional_title' => 'Electrical Engineer · IoT · Web Developer',
                'short_description' => 'Lulusan S-1 Teknik Elektro yang berfokus pada Internet of Things, embedded system, komunikasi data, dan pengembangan aplikasi web.',
                'biography' => "Saya mengembangkan solusi teknologi yang menghubungkan perangkat elektronik, sensor, komunikasi data, basis data, dan aplikasi web.\n\nPortofolio ini menampilkan proyek penelitian, prototipe IoT, sistem monitoring, serta aplikasi yang pernah saya kerjakan.",
                'public_email' => 'admin@example.com',
                'location' => 'Medan, Indonesia',
                'availability_status' => 'Terbuka untuk peluang kerja dan kolaborasi',
                'years_experience' => 1,
                'completed_projects' => 4,
            ]
        );

        Education::query()->updateOrCreate(
            ['institution_name' => 'Universitas Sumatera Utara', 'degree' => 'Sarjana Teknik'],
            [
                'field_of_study' => 'Teknik Elektro',
                'location' => 'Medan',
                'start_year' => 2021,
                'end_year' => 2026,
                'is_current' => false,
                'description' => 'Menyelesaikan pendidikan S-1 Teknik Elektro dengan fokus pada sistem elektronika, IoT, komunikasi data, dan pengembangan sistem.',
                'sort_order' => 1,
                'is_published' => true,
            ]
        );

        Experience::query()->updateOrCreate(
            ['company_name' => 'Proyek Mandiri', 'position' => 'IoT & Web Developer'],
            [
                'employment_type' => 'Project',
                'location' => 'Medan',
                'start_date' => '2024-01-01',
                'end_date' => null,
                'is_current' => true,
                'description' => 'Merancang prototipe IoT, komunikasi MQTT, integrasi sensor, basis data MySQL, dan dashboard Laravel.',
                'sort_order' => 1,
                'is_published' => true,
            ]
        );

        $skillGroups = [
            'Programming' => [
                ['PHP', 85, 'advanced'],
                ['JavaScript', 78, 'advanced'],
                ['C/C++ Embedded', 82, 'advanced'],
                ['Python', 72, 'intermediate'],
            ],
            'Web Development' => [
                ['Laravel', 85, 'advanced'],
                ['Blade & Tailwind CSS', 80, 'advanced'],
                ['REST API', 78, 'advanced'],
            ],
            'Internet of Things' => [
                ['MQTT', 88, 'advanced'],
                ['ESP32 / ESP8266', 85, 'advanced'],
                ['Arduino', 88, 'advanced'],
            ],
            'Database' => [
                ['MySQL / MariaDB', 82, 'advanced'],
            ],
        ];

        $order = 1;
        foreach ($skillGroups as $categoryName => $skills) {
            $category = SkillCategory::query()->updateOrCreate(
                ['name' => $categoryName],
                ['sort_order' => $order++, 'is_active' => true]
            );

            foreach ($skills as $index => [$name, $percentage, $level]) {
                Skill::query()->updateOrCreate(
                    ['name' => $name],
                    [
                        'skill_category_id' => $category->id,
                        'proficiency_level' => $level,
                        'proficiency_percentage' => $percentage,
                        'sort_order' => $index + 1,
                        'is_featured' => true,
                        'is_published' => true,
                    ]
                );
            }
        }

        $iotCategory = ProjectCategory::query()->updateOrCreate(
            ['name' => 'Internet of Things'],
            ['description' => 'Proyek perangkat, sensor, komunikasi data, dan monitoring.', 'sort_order' => 1, 'is_active' => true]
        );

        $webCategory = ProjectCategory::query()->updateOrCreate(
            ['name' => 'Web Development'],
            ['description' => 'Aplikasi web dan dashboard berbasis Laravel.', 'sort_order' => 2, 'is_active' => true]
        );

        Project::query()->updateOrCreate(
            ['title' => 'SIPK — Sistem Informasi Perdagangan Karbon'],
            [
                'project_category_id' => $iotCategory->id,
                'short_description' => 'Sistem pemantauan emisi kendaraan berbasis IoT dengan MQTT, Mosquitto, MySQL, dan dashboard Laravel.',
                'full_description' => "SIPK mengirim data sensor dari perangkat IoT menggunakan pola publish–subscribe MQTT. Data diterima subscriber, disimpan ke MySQL, dan divisualisasikan melalui aplikasi web Laravel.\n\nPengujian mencakup integritas data, ukuran payload, pengiriman massal, serta buffer ketika koneksi terputus.",
                'technologies' => ['Laravel', 'MQTT', 'Mosquitto', 'MySQL', 'Arduino UNO R4 WiFi'],
                'project_year' => 2026,
                'project_status' => 'completed',
                'is_featured' => true,
                'is_published' => true,
                'sort_order' => 1,
                'published_at' => now(),
            ]
        );

        Project::query()->updateOrCreate(
            ['title' => 'Scholar Shield — Monitoring Ujian'],
            [
                'project_category_id' => $iotCategory->id,
                'short_description' => 'Sistem monitoring peserta ujian menggunakan ESP32-CAM, MPU6050, dan dashboard web.',
                'full_description' => 'Prototipe memantau kemiringan kepala peserta dan menyediakan stream kamera serta pencatatan aktivitas melalui dashboard.',
                'technologies' => ['ESP32-CAM', 'MPU6050', 'ESP8266', 'Laravel', 'MySQL'],
                'project_year' => 2025,
                'project_status' => 'prototype',
                'is_featured' => true,
                'is_published' => true,
                'sort_order' => 2,
                'published_at' => now(),
            ]
        );

        Project::query()->updateOrCreate(
            ['title' => 'RFID Laundry Tracking'],
            [
                'project_category_id' => $webCategory->id,
                'short_description' => 'Aplikasi pelacakan linen rumah sakit menggunakan UHF RFID, Android scanner, dan Laravel API.',
                'full_description' => 'Sistem mencatat pergerakan linen masuk dan keluar, menerapkan anti-double-scan, serta menyediakan statistik dashboard.',
                'technologies' => ['Laravel API', 'Android', 'UHF RFID', 'MySQL'],
                'project_year' => 2025,
                'project_status' => 'completed',
                'is_featured' => true,
                'is_published' => true,
                'sort_order' => 3,
                'published_at' => now(),
            ]
        );

        Certificate::query()->updateOrCreate(
            ['title' => 'Sertifikat Kompetensi Contoh'],
            [
                'issuer' => 'Penerbit Sertifikat',
                'description' => 'Ganti data contoh ini melalui dashboard administrator.',
                'issued_at' => now()->subYear(),
                'sort_order' => 1,
                'is_featured' => true,
                'is_published' => true,
            ]
        );

        $services = [
            ['Pengembangan Sistem IoT', 'Perancangan prototipe sensor, mikrokontroler, komunikasi MQTT, dan integrasi dashboard.', '⚡'],
            ['Pengembangan Aplikasi Laravel', 'Pembuatan aplikasi web, dashboard administrator, REST API, dan basis data.', '⌘'],
            ['Integrasi Perangkat & Dashboard', 'Menghubungkan perangkat embedded dengan backend, database, dan visualisasi data.', '◈'],
        ];

        foreach ($services as $index => [$name, $description, $icon]) {
            Service::query()->updateOrCreate(
                ['name' => $name],
                [
                    'short_description' => $description,
                    'icon' => $icon,
                    'sort_order' => $index + 1,
                    'is_featured' => true,
                    'is_published' => true,
                ]
            );
        }

        $articleCategory = ArticleCategory::query()->updateOrCreate(
            ['name' => 'Teknologi'],
            ['description' => 'Artikel seputar teknologi dan pengembangan sistem.', 'is_active' => true]
        );

        Article::query()->updateOrCreate(
            ['title' => 'Mengenal MQTT untuk Sistem Internet of Things'],
            [
                'user_id' => $admin->id,
                'article_category_id' => $articleCategory->id,
                'excerpt' => 'Pengenalan singkat pola publish–subscribe MQTT dan penerapannya pada sistem IoT.',
                'content' => "MQTT merupakan protokol komunikasi ringan yang menggunakan pola publish–subscribe. Perangkat mengirim data ke suatu topik melalui broker, lalu subscriber menerima pesan dari topik tersebut.\n\nArtikel contoh ini dapat diubah atau dihapus melalui dashboard administrator.", 
                'status' => 'published',
                'is_featured' => true,
                'published_at' => now(),
                'meta_description' => 'Pengenalan MQTT dan pola publish–subscribe untuk aplikasi IoT.',
            ]
        );

        $socials = [
            ['GitHub', 'https://github.com/', 1],
            ['LinkedIn', 'https://www.linkedin.com/', 2],
            ['Instagram', 'https://www.instagram.com/', 3],
        ];

        foreach ($socials as [$platform, $url, $sort]) {
            SocialLink::query()->updateOrCreate(
                ['platform' => $platform],
                ['url' => $url, 'sort_order' => $sort, 'is_active' => true]
            );
        }

        $settings = [
            ['general', 'general.site_name', 'PORTOFOLIOKU', 'text', true],
            ['general', 'general.site_description', 'Portofolio profesional bidang teknologi, Teknik Elektro, IoT, embedded system, dan web development.', 'textarea', true],
            ['appearance', 'appearance.default_theme', 'dark', 'text', true],
            ['appearance', 'appearance.primary_color', 'cyan', 'text', true],
            ['seo', 'seo.default_meta_title', 'PORTOFOLIOKU — Ridho Setiawan', 'text', true],
            ['seo', 'seo.default_meta_description', 'Portofolio Ridho Setiawan: Electrical Engineer, IoT, embedded system, dan web developer.', 'textarea', true],
            ['contact', 'contact.admin_email', 'admin@example.com', 'text', false],
        ];

        foreach ($settings as [$group, $key, $value, $type, $public]) {
            Setting::query()->updateOrCreate(
                ['key' => $key],
                compact('group', 'value', 'type') + ['is_public' => $public]
            );
        }
    }
}
