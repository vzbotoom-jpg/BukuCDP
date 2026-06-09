<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Chapter extends Model
{
    protected $fillable = [
        'book_id', 'chapter_number', 'title', 'content', 
        'subtitle', 'order', 'is_free'
    ];
    
    protected $casts = [
        'is_free' => 'boolean',
    ];
    
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }
    
    public function media(): HasMany
    {
        return $this->hasMany(ChapterMedia::class)->orderBy('position');
    }
    
    public function getNextChapterAttribute()
    {
        return Chapter::where('book_id', $this->book_id)
                     ->where('chapter_number', '>', $this->chapter_number)
                     ->orderBy('chapter_number')
                     ->first();
    }
    
    public function getPreviousChapterAttribute()
    {
        return Chapter::where('book_id', $this->book_id)
                     ->where('chapter_number', '<', $this->chapter_number)
                     ->orderBy('chapter_number', 'desc')
                     ->first();
    }
}