<?php

use App\Models\ArticleCategory;
use App\Models\Certificate;
use App\Models\Education;
use App\Models\Experience;
use App\Models\ProjectCategory;
use App\Models\Service;
use App\Models\Skill;
use App\Models\SkillCategory;
use App\Models\SocialLink;

return [
    'experiences' => [
        'title' => 'Pengalaman',
        'model' => Experience::class,
        'search' => ['company_name', 'position'],
        'order_by' => ['sort_order', 'asc'],
        'columns' => [
            'company_name' => 'Perusahaan',
            'position' => 'Posisi',
            'start_date' => 'Mulai',
            'is_published' => 'Publik',
        ],
        'fields' => [
            'company_name' => ['label' => 'Nama Perusahaan', 'type' => 'text', 'rules' => ['required', 'string', 'max:150']],
            'position' => ['label' => 'Posisi', 'type' => 'text', 'rules' => ['required', 'string', 'max:150']],
            'employment_type' => ['label' => 'Tipe Pekerjaan', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:50']],
            'location' => ['label' => 'Lokasi', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:150']],
            'start_date' => ['label' => 'Tanggal Mulai', 'type' => 'date', 'rules' => ['required', 'date']],
            'end_date' => ['label' => 'Tanggal Selesai', 'type' => 'date', 'rules' => ['nullable', 'date', 'after_or_equal:start_date']],
            'is_current' => ['label' => 'Sedang Berlangsung', 'type' => 'checkbox', 'rules' => ['nullable', 'boolean']],
            'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'rules' => ['nullable', 'string']],
            'company_logo' => ['label' => 'Logo Perusahaan', 'type' => 'file', 'rules' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'], 'directory' => 'experiences'],
            'company_url' => ['label' => 'Website Perusahaan', 'type' => 'url', 'rules' => ['nullable', 'url', 'max:255']],
            'sort_order' => ['label' => 'Urutan', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0']],
            'is_published' => ['label' => 'Publikasikan', 'type' => 'checkbox', 'rules' => ['nullable', 'boolean']],
        ],
    ],

    'educations' => [
        'title' => 'Pendidikan',
        'model' => Education::class,
        'search' => ['institution_name', 'degree', 'field_of_study'],
        'order_by' => ['sort_order', 'asc'],
        'columns' => [
            'institution_name' => 'Institusi',
            'degree' => 'Jenjang',
            'start_year' => 'Mulai',
            'is_published' => 'Publik',
        ],
        'fields' => [
            'institution_name' => ['label' => 'Nama Institusi', 'type' => 'text', 'rules' => ['required', 'string', 'max:180']],
            'degree' => ['label' => 'Jenjang / Gelar', 'type' => 'text', 'rules' => ['required', 'string', 'max:150']],
            'field_of_study' => ['label' => 'Program Studi', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:150']],
            'location' => ['label' => 'Lokasi', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:150']],
            'start_year' => ['label' => 'Tahun Mulai', 'type' => 'number', 'rules' => ['required', 'integer', 'min:1950', 'max:2100']],
            'end_year' => ['label' => 'Tahun Selesai', 'type' => 'number', 'rules' => ['nullable', 'integer', 'gte:start_year', 'max:2100']],
            'is_current' => ['label' => 'Sedang Ditempuh', 'type' => 'checkbox', 'rules' => ['nullable', 'boolean']],
            'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'rules' => ['nullable', 'string']],
            'institution_logo' => ['label' => 'Logo Institusi', 'type' => 'file', 'rules' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'], 'directory' => 'educations'],
            'sort_order' => ['label' => 'Urutan', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0']],
            'is_published' => ['label' => 'Publikasikan', 'type' => 'checkbox', 'rules' => ['nullable', 'boolean']],
        ],
    ],

    'skill-categories' => [
        'title' => 'Kategori Skill',
        'model' => SkillCategory::class,
        'search' => ['name'],
        'order_by' => ['sort_order', 'asc'],
        'columns' => ['name' => 'Nama', 'slug' => 'Slug', 'is_active' => 'Aktif'],
        'fields' => [
            'name' => ['label' => 'Nama Kategori', 'type' => 'text', 'rules' => ['required', 'string', 'max:100']],
            'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'rules' => ['nullable', 'string']],
            'icon' => ['label' => 'Ikon / Emoji', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:100']],
            'sort_order' => ['label' => 'Urutan', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0']],
            'is_active' => ['label' => 'Aktif', 'type' => 'checkbox', 'rules' => ['nullable', 'boolean']],
        ],
    ],

    'skills' => [
        'title' => 'Skills',
        'model' => Skill::class,
        'with' => ['category'],
        'search' => ['name'],
        'order_by' => ['sort_order', 'asc'],
        'columns' => [
            'name' => 'Skill',
            'category.name' => 'Kategori',
            'proficiency_percentage' => 'Kemampuan',
            'is_published' => 'Publik',
        ],
        'fields' => [
            'skill_category_id' => [
                'label' => 'Kategori',
                'type' => 'select_relation',
                'rules' => ['required', 'exists:skill_categories,id'],
                'model' => SkillCategory::class,
                'option_label' => 'name',
            ],
            'name' => ['label' => 'Nama Skill', 'type' => 'text', 'rules' => ['required', 'string', 'max:100']],
            'icon' => ['label' => 'Ikon / Logo', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:255']],
            'proficiency_level' => [
                'label' => 'Level',
                'type' => 'select',
                'rules' => ['required', 'in:beginner,intermediate,advanced,expert'],
                'options' => [
                    'beginner' => 'Pemula',
                    'intermediate' => 'Menengah',
                    'advanced' => 'Mahir',
                    'expert' => 'Ahli',
                ],
            ],
            'proficiency_percentage' => ['label' => 'Persentase', 'type' => 'number', 'rules' => ['required', 'integer', 'min:0', 'max:100']],
            'short_description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'rules' => ['nullable', 'string']],
            'years_experience' => ['label' => 'Tahun Pengalaman', 'type' => 'number', 'step' => '0.1', 'rules' => ['nullable', 'numeric', 'min:0', 'max:99']],
            'sort_order' => ['label' => 'Urutan', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0']],
            'is_featured' => ['label' => 'Unggulan', 'type' => 'checkbox', 'rules' => ['nullable', 'boolean']],
            'is_published' => ['label' => 'Publikasikan', 'type' => 'checkbox', 'rules' => ['nullable', 'boolean']],
        ],
    ],

    'project-categories' => [
        'title' => 'Kategori Proyek',
        'model' => ProjectCategory::class,
        'search' => ['name'],
        'order_by' => ['sort_order', 'asc'],
        'columns' => ['name' => 'Nama', 'slug' => 'Slug', 'is_active' => 'Aktif'],
        'fields' => [
            'name' => ['label' => 'Nama Kategori', 'type' => 'text', 'rules' => ['required', 'string', 'max:100']],
            'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'rules' => ['nullable', 'string']],
            'sort_order' => ['label' => 'Urutan', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0']],
            'is_active' => ['label' => 'Aktif', 'type' => 'checkbox', 'rules' => ['nullable', 'boolean']],
        ],
    ],

    'certificates' => [
        'title' => 'Sertifikat',
        'model' => Certificate::class,
        'search' => ['title', 'issuer'],
        'order_by' => ['sort_order', 'asc'],
        'columns' => [
            'title' => 'Sertifikat',
            'issuer' => 'Penerbit',
            'issued_at' => 'Tanggal',
            'is_published' => 'Publik',
        ],
        'fields' => [
            'title' => ['label' => 'Nama Sertifikat', 'type' => 'text', 'rules' => ['required', 'string', 'max:180']],
            'issuer' => ['label' => 'Penerbit', 'type' => 'text', 'rules' => ['required', 'string', 'max:150']],
            'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'rules' => ['nullable', 'string']],
            'issued_at' => ['label' => 'Tanggal Terbit', 'type' => 'date', 'rules' => ['nullable', 'date']],
            'expires_at' => ['label' => 'Tanggal Kedaluwarsa', 'type' => 'date', 'rules' => ['nullable', 'date', 'after_or_equal:issued_at']],
            'credential_id' => ['label' => 'Credential ID', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:150']],
            'credential_url' => ['label' => 'URL Verifikasi', 'type' => 'url', 'rules' => ['nullable', 'url', 'max:255']],
            'image_path' => ['label' => 'Gambar Sertifikat', 'type' => 'file', 'rules' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'], 'directory' => 'certificates'],
            'sort_order' => ['label' => 'Urutan', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0']],
            'is_featured' => ['label' => 'Unggulan', 'type' => 'checkbox', 'rules' => ['nullable', 'boolean']],
            'is_published' => ['label' => 'Publikasikan', 'type' => 'checkbox', 'rules' => ['nullable', 'boolean']],
        ],
    ],

    'services' => [
        'title' => 'Layanan',
        'model' => Service::class,
        'search' => ['name'],
        'order_by' => ['sort_order', 'asc'],
        'columns' => [
            'name' => 'Layanan',
            'starting_price' => 'Harga Mulai',
            'is_featured' => 'Unggulan',
            'is_published' => 'Publik',
        ],
        'fields' => [
            'name' => ['label' => 'Nama Layanan', 'type' => 'text', 'rules' => ['required', 'string', 'max:150']],
            'icon' => ['label' => 'Ikon / Emoji', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:100']],
            'short_description' => ['label' => 'Deskripsi Singkat', 'type' => 'textarea', 'rules' => ['required', 'string', 'max:2000']],
            'full_description' => ['label' => 'Deskripsi Lengkap', 'type' => 'textarea', 'rules' => ['nullable', 'string']],
            'starting_price' => ['label' => 'Harga Mulai', 'type' => 'number', 'rules' => ['nullable', 'numeric', 'min:0']],
            'sort_order' => ['label' => 'Urutan', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0']],
            'is_featured' => ['label' => 'Unggulan', 'type' => 'checkbox', 'rules' => ['nullable', 'boolean']],
            'is_published' => ['label' => 'Publikasikan', 'type' => 'checkbox', 'rules' => ['nullable', 'boolean']],
        ],
    ],

    'article-categories' => [
        'title' => 'Kategori Artikel',
        'model' => ArticleCategory::class,
        'search' => ['name'],
        'order_by' => ['name', 'asc'],
        'columns' => ['name' => 'Nama', 'slug' => 'Slug', 'is_active' => 'Aktif'],
        'fields' => [
            'name' => ['label' => 'Nama Kategori', 'type' => 'text', 'rules' => ['required', 'string', 'max:100']],
            'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'rules' => ['nullable', 'string']],
            'is_active' => ['label' => 'Aktif', 'type' => 'checkbox', 'rules' => ['nullable', 'boolean']],
        ],
    ],

    'social-links' => [
        'title' => 'Media Sosial',
        'model' => SocialLink::class,
        'search' => ['platform', 'username'],
        'order_by' => ['sort_order', 'asc'],
        'columns' => [
            'platform' => 'Platform',
            'username' => 'Username',
            'url' => 'URL',
            'is_active' => 'Aktif',
        ],
        'fields' => [
            'platform' => ['label' => 'Platform', 'type' => 'text', 'rules' => ['required', 'string', 'max:50']],
            'label' => ['label' => 'Label', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:100']],
            'url' => ['label' => 'URL', 'type' => 'url', 'rules' => ['required', 'url', 'max:255']],
            'icon' => ['label' => 'Ikon', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:100']],
            'username' => ['label' => 'Username', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:100']],
            'sort_order' => ['label' => 'Urutan', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0']],
            'is_active' => ['label' => 'Aktif', 'type' => 'checkbox', 'rules' => ['nullable', 'boolean']],
        ],
    ],
];
