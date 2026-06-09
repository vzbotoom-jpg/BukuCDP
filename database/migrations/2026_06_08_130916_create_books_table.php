<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('author');
            $table->string('illustrator')->nullable();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->text('synopsis')->nullable();
            $table->string('cover_image')->nullable();
            
            // Front matter (bagian awal buku)
            $table->text('title_page')->nullable();
            $table->text('welcome_message')->nullable();
            $table->text('foreword')->nullable(); // Kata Pengantar
            $table->text('preface')->nullable(); // Prakata
            $table->text('acknowledgments')->nullable(); // Ucapan Terima Kasih
            
            // Back matter (bagian akhir buku)
            $table->text('bibliography')->nullable(); // Daftar Pustaka
            $table->text('glossary')->nullable(); // Glosarium
            $table->text('index')->nullable(); // Indeks
            $table->text('about_author')->nullable(); // Tentang Penulis
            
            $table->integer('total_chapters')->default(0);
            $table->integer('total_pages')->default(0);
            $table->integer('total_views')->default(0);
            $table->integer('total_downloads')->default(0);
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->timestamp('published_at')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};