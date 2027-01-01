<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Page;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $admin = User::query()->firstOrCreate(
            ['email' => 'admin@kabardusun.test'],
            [
                'name' => 'Admin Desa',
                'password' => 'password',
                'role' => UserRole::Admin,
                'is_active' => true,
            ],
        );

        User::query()->firstOrCreate(
            ['email' => 'editor@kabardusun.test'],
            [
                'name' => 'Redaksi Dusun',
                'password' => 'password',
                'role' => UserRole::Editor,
                'is_active' => true,
            ],
        );

        $categories = [
            'Pemerintahan' => 'Informasi resmi, kebijakan, dan pelayanan desa.',
            'Pembangunan' => 'Progres infrastruktur, anggaran, dan dana desa.',
            'Ekonomi & UMKM' => 'Potensi lokal, pertanian, dan produk warga.',
            'Sosial & Budaya' => 'Kegiatan masyarakat, tradisi, dan gotong royong.',
            'Kesehatan' => 'Posyandu, imunisasi, dan layanan kesehatan desa.',
        ];

        foreach ($categories as $name => $description) {
            Category::query()->firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'description' => $description],
            );
        }

        $pages = [
            'sejarah' => [
                'title' => 'Sejarah Desa',
                'content' => '<p>Konten sejarah desa dapat diperbarui melalui dashboard admin.</p>',
            ],
            'visi-misi' => [
                'title' => 'Visi & Misi',
                'content' => '<p>Konten visi dan misi desa dapat diperbarui melalui dashboard admin.</p>',
            ],
            'perangkat-desa' => [
                'title' => 'Perangkat Desa',
                'content' => '<p>Daftar struktur perangkat desa dapat diperbarui melalui dashboard admin.</p>',
            ],
        ];

        foreach ($pages as $slug => $data) {
            Page::query()->firstOrCreate(
                ['slug' => $slug],
                [
                    'title' => $data['title'],
                    'content' => $data['content'],
                    'updated_by' => $admin->id
                ]
            );
        }
    }
}
