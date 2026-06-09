<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\Chapter;
use App\Models\ChapterMedia;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BooksSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan categories sudah ada
        $categories = Category::all();
        
        if ($categories->isEmpty()) {
            $this->call(CategoriesSeeder::class);
            $categories = Category::all();
        }
        
        $booksData = [
            [
                'title' => 'Gaga Gajah di Sekolah Baru',
                'author' => 'Shinta Handini',
                'illustrator' => 'Meols',
                'category_id' => $categories->where('name', 'Anak-anak')->first()->id ?? 1,
                'synopsis' => 'Kisah seekor gajah yang bersekolah di tempat baru dan belajar beradaptasi dengan teman-teman barunya.',
                'total_views' => 1239,
                'rating' => 4.2,
                'status' => 'published',
                'published_at' => now(),
            ],
            [
                'title' => 'Selamat Tidur Kola',
                'author' => 'Veronika W',
                'illustrator' => '',
                'category_id' => $categories->where('name', 'Anak-anak')->first()->id ?? 1,
                'synopsis' => 'Cerita pengantar tidur yang manis tentang Kola si beruang kecil.',
                'total_views' => 1239,
                'rating' => 4.5,
                'status' => 'published',
                'published_at' => now(),
            ],
            [
                'title' => 'Rahasia Teba',
                'author' => 'Sarah Fauzia',
                'illustrator' => 'Widya Sari',
                'category_id' => $categories->where('name', 'Fiksi')->first()->id ?? 2,
                'synopsis' => 'Misteri yang tersembunyi di desa Teba dan perjuangan seorang anak untuk mengungkapnya.',
                'total_views' => 26,
                'rating' => 5.0,
                'status' => 'published',
                'published_at' => now(),
            ],
            [
                'title' => 'Loli dari Tobati',
                'author' => 'Dizkiy el Khudi',
                'illustrator' => 'Rousyan',
                'category_id' => $categories->where('name', 'Cerita Rakyat')->first()->id ?? 3,
                'synopsis' => 'Kisah legenda dari tanah Tobati yang penuh dengan nilai-nilai kearifan lokal.',
                'total_views' => 2192,
                'rating' => 3.8,
                'status' => 'published',
                'published_at' => now(),
            ],
            [
                'title' => 'Mato si Pohan Matoa',
                'author' => 'Watiek Ideo',
                'illustrator' => '',
                'category_id' => $categories->where('name', 'Hewan dan Tumbuhan')->first()->id ?? 4,
                'synopsis' => 'Petualangan Mato, pohon matoa yang ingin menjelajahi dunia.',
                'total_views' => 707,
                'rating' => 3.3,
                'status' => 'published',
                'published_at' => now(),
            ],
            [
                'title' => 'Labi Percaya Diri',
                'author' => 'Sarah Fauzia',
                'illustrator' => 'Widya Sari',
                'category_id' => $categories->where('name', 'Fiksi')->first()->id ?? 2,
                'synopsis' => 'Kisah tentang seekor labi-labi yang belajar untuk percaya diri.',
                'total_views' => 1,
                'rating' => 4.0,
                'status' => 'published',
                'published_at' => now(),
            ],
            [
                'title' => 'Ke Mana Balon Itu Pergi',
                'author' => 'Watiek Ideo',
                'illustrator' => 'Sicaa Angreani',
                'category_id' => $categories->where('name', 'Anak-anak')->first()->id ?? 1,
                'synopsis' => 'Mengikuti perjalanan sebuah balon merah yang terbang meninggalkan pemiliknya.',
                'total_views' => 345,
                'rating' => 4.7,
                'status' => 'published',
                'published_at' => now(),
            ],
            [
                'title' => 'Cring Cring',
                'author' => 'Dewi Cholidul',
                'illustrator' => 'Felisha',
                'category_id' => $categories->where('name', 'Anak-anak')->first()->id ?? 1,
                'synopsis' => 'Cerita tentang suara-suara menarik yang ada di sekitar kita.',
                'total_views' => 567,
                'rating' => 4.3,
                'status' => 'published',
                'published_at' => now(),
            ],
            [
                'title' => 'Lomba Tebak Cepat',
                'author' => 'Dian Sukma Kuswardhani',
                'illustrator' => '',
                'category_id' => $categories->where('name', 'Pendidikan')->first()->id ?? 5,
                'synopsis' => 'Serunya mengikuti lomba tebak cepat bersama teman-teman.',
                'total_views' => 899,
                'rating' => 4.1,
                'status' => 'published',
                'published_at' => now(),
            ],
            [
                'title' => 'Merah',
                'author' => 'Andrea Sharon',
                'illustrator' => 'Andrea Sharon',
                'category_id' => $categories->where('name', 'Fiksi')->first()->id ?? 2,
                'synopsis' => 'Eksplorasi warna merah dalam berbagai aspek kehidupan.',
                'total_views' => 98,
                'rating' => 3.2,
                'status' => 'published',
                'published_at' => now(),
            ],
            [
                'title' => 'Gempa!',
                'author' => 'Dewi Cendika',
                'illustrator' => '',
                'category_id' => $categories->where('name', 'Kebencanaan')->first()->id ?? 6,
                'synopsis' => 'Panduan menghadapi gempa bumi untuk anak-anak.',
                'total_views' => 485,
                'rating' => 4.6,
                'status' => 'published',
                'published_at' => now(),
            ],
            [
                'title' => 'Es Pelangi',
                'author' => 'Nursanti Riandini',
                'illustrator' => '',
                'category_id' => $categories->where('name', 'Kuliner')->first()->id ?? 7,
                'synopsis' => 'Resep dan cerita di balik es pelangi yang menyegarkan.',
                'total_views' => 376,
                'rating' => 4.4,
                'status' => 'published',
                'published_at' => now(),
            ],
        ];
        
        foreach ($booksData as $bookData) {
            $book = Book::create([
                'title' => $bookData['title'],
                'slug' => Str::slug($bookData['title']),
                'author' => $bookData['author'],
                'illustrator' => $bookData['illustrator'],
                'category_id' => $bookData['category_id'],
                'synopsis' => $bookData['synopsis'],
                'total_views' => $bookData['total_views'],
                'total_downloads' => rand(10, 500),
                'status' => $bookData['status'],
                'published_at' => $bookData['published_at'],
            ]);
            
            // Tambahkan chapters untuk setiap buku
            for ($i = 1; $i <= 5; $i++) {
                Chapter::create([
                    'book_id' => $book->id,
                    'chapter_number' => $i,
                    'title' => "Bab $i: " . $this->getChapterTitle($i),
                    'content' => $this->getDummyContent(),
                    'order' => $i,
                ]);
            }
        }
    }
    
    private function getChapterTitle($number)
    {
        $titles = [
            1 => 'Memulai Petualangan',
            2 => 'Tantangan Pertama',
            3 => 'Belajar dari Kesalahan',
            4 => 'Teman Sejati',
            5 => 'Akhir yang Bahagia',
        ];
        
        return $titles[$number] ?? 'Bab ' . $number;
    }
    
    private function getDummyContent()
    {
        return '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris.</p>
                <p>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
                <p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo.</p>';
    }
}