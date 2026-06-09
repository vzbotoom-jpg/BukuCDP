<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of all books.
     */
    public function index(Request $request)
    {
        $query = Book::with('category')->published();
        
        // Filter by category/theme
        if ($request->has('theme') && $request->theme) {
            $query->where('category_id', $request->theme);
        }
        
        // Filter by type (audio/video)
        if ($request->has('tipe')) {
            if ($request->tipe === 'audio') {
                $query->whereHas('chapters.media', function($q) {
                    $q->where('type', 'audio');
                });
            } elseif ($request->tipe === 'video') {
                $query->whereHas('chapters.media', function($q) {
                    $q->where('type', 'video');
                });
            }
        }
        
        // Filter by jenjang (pendidikan)
        if ($request->has('jenjang') && $request->jenjang) {
            // Sesuaikan dengan kebutuhan, misalnya berdasarkan kategori atau field jenjang
            $query->where('jenjang', $request->jenjang);
        }
        
        // Search by keyword
        if ($request->has('keyword') && $request->keyword) {
            $keyword = $request->keyword;
            $query->where(function($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                  ->orWhere('author', 'like', "%{$keyword}%")
                  ->orWhere('synopsis', 'like', "%{$keyword}%");
            });
        }
        
        $books = $query->latest()->paginate(24);
        $categories = Category::all();
        
        return view('books.index', compact('books', 'categories'));
    }
    
    /**
     * Display books by category.
     */
    public function byCategory($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $books = Book::with('category')
            ->where('category_id', $category->id)
            ->published()
            ->latest()
            ->paginate(24);
        
        return view('books.category', compact('category', 'books'));
    }
    
    /**
     * Search books.
     */
    public function search(Request $request)
    {
        $query = $request->get('q');
        $books = Book::where('title', 'like', "%{$query}%")
            ->orWhere('author', 'like', "%{$query}%")
            ->published()
            ->paginate(24);
        
        return view('books.search', compact('books', 'query'));
    }
}