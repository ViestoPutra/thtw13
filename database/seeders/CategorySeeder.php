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
            ['name' => 'IT & Jaringan', 'description' => 'Masalah jaringan, WiFi, dan sistem IT'],
            ['name' => 'Kebersihan', 'description' => 'Masalah kebersihan dan sanitasi kampus'],
            ['name' => 'Fasilitas Kelas', 'description' => 'Masalah fasilitas di ruang kelas'],
            ['name' => 'Listrik & Air', 'description' => 'Masalah instalasi listrik dan air'],
            ['name' => 'Furniture & Peralatan', 'description' => 'Masalah meja, kursi, dan peralatan lainnya'],
            ['name' => 'Keamanan', 'description' => 'Masalah keamanan di kampus'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
