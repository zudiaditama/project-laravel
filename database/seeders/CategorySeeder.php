<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Kebersihan Lingkungan',
                'description' => 'Laporan tentang masalah kebersihan dan sampah di lingkungan',
                'icon' => '🗑️',
                'order' => 1,
            ],
            [
                'name' => 'Infrastruktur Jalan',
                'description' => 'Laporan tentang kerusakan jalan, lubang, atau masalah infrastruktur jalan',
                'icon' => '🛣️',
                'order' => 2,
            ],
            [
                'name' => 'Layanan Publik',
                'description' => 'Laporan tentang kualitas layanan publik yang diterima',
                'icon' => '🏛️',
                'order' => 3,
            ],
            [
                'name' => 'Keamanan Lingkungan',
                'description' => 'Laporan tentang kejadian kriminal atau ancaman keamanan',
                'icon' => '🚨',
                'order' => 4,
            ],
            [
                'name' => 'Air & Sanitasi',
                'description' => 'Laporan tentang masalah air bersih dan sanitasi',
                'icon' => '💧',
                'order' => 5,
            ],
            [
                'name' => 'Listrik & Energi',
                'description' => 'Laporan tentang masalah listrik atau pemadaman',
                'icon' => '💡',
                'order' => 6,
            ],
            [
                'name' => 'Pendidikan',
                'description' => 'Laporan tentang masalah pendidikan dan sekolah',
                'icon' => '📚',
                'order' => 7,
            ],
            [
                'name' => 'Kesehatan',
                'description' => 'Laporan tentang masalah kesehatan dan fasilitas kesehatan',
                'icon' => '🏥',
                'order' => 8,
            ],
            [
                'name' => 'Transportasi',
                'description' => 'Laporan tentang masalah transportasi publik',
                'icon' => '🚌',
                'order' => 9,
            ],
            [
                'name' => 'Lainnya',
                'description' => 'Laporan untuk masalah lainnya yang tidak termasuk kategori di atas',
                'icon' => '❓',
                'order' => 10,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
