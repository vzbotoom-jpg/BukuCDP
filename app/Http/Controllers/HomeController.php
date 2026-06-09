<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $books = Book::with('category')
            ->published()
            ->latest()
            ->paginate(12);
        
        $featuredBooks = Book::with('category')
            ->published()
            ->latest()
            ->take(8)
            ->get();
            
        $popularBooks = Book::with('category')
            ->published()
            ->orderBy('total_views', 'desc')
            ->take(6)
            ->get();
            
        $newBooks = Book::with('category')
            ->published()
            ->whereNotNull('published_at')
            ->orderBy('published_at', 'desc')
            ->take(6)
            ->get();
            
        $categories = Category::withCount(['books' => function($query) {
            $query->published();
        }])->get();
        
        $videoBooks = Book::published()
            ->whereHas('chapters.media', function($q) {
                $q->where('type', 'video');
            })
            ->take(6)
            ->get();
        
        return view('home.index', compact('books', 'featuredBooks', 'popularBooks', 'newBooks', 'categories', 'videoBooks'));
    }
    
    public function show($slug)
    {
        $book = Book::with(['category', 'chapters' => function($q) {
            $q->orderBy('chapter_number');
        }])->where('slug', $slug)->firstOrFail();
        
        $book->incrementViews();
        
        $relatedBooks = Book::where('category_id', $book->category_id)
            ->where('id', '!=', $book->id)
            ->published()
            ->take(4)
            ->get();
        
        $userProgress = null;
        if (auth()->check()) {
            $userProgress = auth()->user()->getReadingProgressForBook($book->id);
        }
        
        return view('home.book-detail', compact('book', 'relatedBooks', 'userProgress'));
    }
    
    public function read($slug, $chapterNumber = null)
    {
        $book = Book::with(['chapters' => function($q) {
            $q->orderBy('chapter_number');
        }, 'chapters.media'])->where('slug', $slug)->firstOrFail();
        
        if ($book->status !== 'published') {
            abort(404);
        }
        
        // Jika chapter number tidak ditentukan, ambil chapter pertama
        if (!$chapterNumber && $book->chapters->isNotEmpty()) {
            $chapterNumber = $book->chapters->first()->chapter_number;
        }
        
        $currentChapter = $book->chapters->where('chapter_number', $chapterNumber)->first();
        
        if (!$currentChapter) {
            abort(404);
        }
        
        // Update reading progress
        if (auth()->check()) {
            \App\Models\UserReadingProgress::updateOrCreate(
                ['user_id' => auth()->id(), 'book_id' => $book->id],
                ['chapter_id' => $currentChapter->id, 'last_read_at' => now(), 'percentage' => 0]
            );
        }
        
        $nextChapter = $book->chapters->where('chapter_number', '>', $chapterNumber)->first();
        $prevChapter = $book->chapters->where('chapter_number', '<', $chapterNumber)->last();
        
        return view('home.book-read', compact('book', 'currentChapter', 'nextChapter', 'prevChapter'));
    }
    
    public function byCategory($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $books = Book::where('category_id', $category->id)
            ->published()
            ->paginate(12);
        
        return view('home.category', compact('category', 'books'));
    }
    
    public function search(Request $request)
    {
        $query = $request->get('q');
        $books = Book::where('title', 'like', "%{$query}%")
            ->orWhere('author', 'like', "%{$query}%")
            ->orWhere('synopsis', 'like', "%{$query}%")
            ->published()
            ->paginate(12);
        
        return view('home.search', compact('books', 'query'));
    }
}