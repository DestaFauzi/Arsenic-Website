<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BlogSetting;

class BlogSettingsSeeder extends Seeder
{
    public function run(): void
    {
        BlogSetting::firstOrCreate([], [
            'categories' => ['Teknologi', 'Retail', 'ERP', 'Cloud'],
            'trending' => [
                'Meningkatkan Operasional Retail',
                'Memulai Transformasi Digital',
                'Integrasi Sistem Multi-Channel'
            ],
            'authors' => ['Tim Arsenic', 'Andi', 'Sari'],
        ]);
    }
}