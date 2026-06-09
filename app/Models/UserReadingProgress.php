<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserReadingProgress extends Model
{
    protected $table = 'user_reading_progress';
    
    protected $fillable = [
        'user_id', 'book_id', 'chapter_id', 'last_page', 'percentage', 'last_read_at'
    ];
    
    protected $casts = [
        'last_read_at' => 'datetime',
        'percentage' => 'float',
    ];
    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }
    
    public function chapter(): BelongsTo
    {
        return $this->belongsTo(Chapter::class);
    }
}