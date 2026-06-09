<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategoriesSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Fiksi', 'slug' => 'fiksi', 'icon' => 'book-open', 'description' => 'Cerita fiksi dari berbagai genre'],
            ['name' => 'Non-Fiksi', 'slug' => 'non-fiksi', 'icon' => 'book', 'description' => 'Buku berdasarkan fakta dan kejadian nyata'],
            ['name' => 'Pendidikan', 'slug' => 'pendidikan', 'icon' => 'graduation-cap', 'description' => 'Buku pelajaran dan referensi pendidikan'],
            ['name' => 'Anak-anak', 'slug' => 'anak-anak', 'icon' => 'smile', 'description' => 'Buku cerita dan edukasi untuk anak'],
            ['name' => 'Komik', 'slug' => 'komik', 'icon' => 'image', 'description' => 'Komik dan graphic novel'],
            ['name' => 'Agama', 'slug' => 'agama', 'icon' => 'pray', 'description' => 'Buku keagamaan dan spiritual'],
            ['name' => 'Sejarah', 'slug' => 'sejarah', 'icon' => 'history', 'description' => 'Buku sejarah dan biografi'],
            ['name' => 'Teknologi', 'slug' => 'teknologi', 'icon' => 'microchip', 'description' => 'Buku tentang teknologi dan programming'],
        ];
        
        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}