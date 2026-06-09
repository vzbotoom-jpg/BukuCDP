<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'avatar',
        'bio',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Cek apakah user adalah admin
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    /**
     * Relasi dengan buku yang didownload
     */
    public function userDownloads()
    {
        return $this->hasMany(UserDownload::class);
    }

    /**
     * Relasi dengan buku yang didownload (many-to-many)
     */
    public function downloadedBooks()
    {
        return $this->belongsToMany(Book::class, 'user_downloads')
                    ->withTimestamps()
                    ->withPivot('downloaded_at', 'format');
    }
    
    /**
     * Relasi dengan progress membaca
     */
    public function readingProgress()
    {
        return $this->hasMany(UserReadingProgress::class);
    }
    
    /**
     * Mendapatkan progress membaca untuk buku tertentu
     */
    public function getReadingProgressForBook($bookId)
    {
        return $this->readingProgress()->where('book_id', $bookId)->first();
    }
    
    /**
     * Cek apakah user sudah mendownload buku tertentu
     */
    public function hasDownloaded($bookId)
    {
        return $this->downloadedBooks()->where('book_id', $bookId)->exists();
    }
}