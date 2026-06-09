<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\UserDownload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MyLibraryController extends Controller
{
    /**
     * Menampilkan daftar buku yang sudah didownload user
     */
    public function index()
    {
        $user = Auth::user();
        
        // Mengambil buku yang sudah didownload dengan pagination
        $downloadedBooks = $user->downloadedBooks()
            ->latest('user_downloads.downloaded_at')
            ->paginate(12);
        
        // Mengambil progress membaca
        $readingProgress = $user->readingProgress()
            ->with('book')
            ->get();
        
        return view('user.my-library', compact('downloadedBooks', 'readingProgress'));
    }
    
    /**
     * Menambahkan buku ke pustaka (download)
     */
    public function download(Request $request, Book $book)
    {
        // Cek apakah buku sudah dipublish
        if ($book->status !== 'published') {
            return back()->with('error', 'Buku belum tersedia untuk diunduh.');
        }
        
        // Cek apakah sudah pernah download
        $hasDownloaded = Auth::user()->hasDownloaded($book->id);
        
        if (!$hasDownloaded) {
            // Tambahkan ke user_downloads
            UserDownload::create([
                'user_id' => Auth::id(),
                'book_id' => $book->id,
                'format' => $request->input('format', 'pdf'),
                'downloaded_at' => now(),
            ]);
            
            // Increment total downloads buku
            $book->increment('total_downloads');
            
            return back()->with('success', 'Buku berhasil ditambahkan ke pustaka.');
        }
        
        return back()->with('info', 'Buku sudah ada di pustaka Anda.');
    }
    
    /**
     * Menghapus buku dari pustaka
     */
    public function removeFromLibrary(Book $book)
    {
        $download = UserDownload::where('user_id', Auth::id())
            ->where('book_id', $book->id)
            ->first();
            
        if ($download) {
            $download->delete();
            return back()->with('success', 'Buku berhasil dihapus dari pustaka.');
        }
        
        return back()->with('error', 'Buku tidak ditemukan di pustaka.');
    }
}