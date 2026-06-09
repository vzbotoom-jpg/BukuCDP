<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooks = Book::count();
        $publishedBooks = Book::where('status', 'published')->count();
        $totalUsers = User::count();
        $totalCategories = Category::count();
        $totalViews = Book::sum('total_views');
        $totalDownloads = Book::sum('total_downloads');
        
        $recentBooks = Book::with('category')
            ->latest()
            ->take(5)
            ->get();
            
        $popularBooks = Book::orderBy('total_views', 'desc')
            ->take(5)
            ->get();
            
        $booksByCategory = Category::withCount('books')
            ->having('books_count', '>', 0)
            ->get();
            
        $monthlyStats = DB::table('books')
            ->select(DB::raw('MONTH(created_at) as month'), DB::raw('COUNT(*) as count'))
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->get();
        
        return view('admin.dashboard', compact(
            'totalBooks', 'publishedBooks', 'totalUsers', 'totalCategories',
            'totalViews', 'totalDownloads', 'recentBooks', 'popularBooks',
            'booksByCategory', 'monthlyStats'
        ));
    }
}