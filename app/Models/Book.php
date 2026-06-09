<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Cviebrock\EloquentSluggable\Sluggable;

class Book extends Model
{
    use Sluggable;
    
    protected $fillable = [
        'title', 'slug', 'author', 'illustrator', 'category_id',
        'synopsis', 'cover_image', 'title_page', 'welcome_message',
        'foreword', 'preface', 'acknowledgments', 'bibliography',
        'glossary', 'index', 'about_author', 'total_chapters',
        'total_pages', 'total_views', 'total_downloads', 'status', 'published_at'
    ];
    
    protected $casts = [
        'published_at' => 'datetime',
    ];
    
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title'
            ]
        ];
    }
    
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
    
    public function chapters(): HasMany
    {
        return $this->hasMany(Chapter::class)->orderBy('chapter_number');
    }
    
    public function userDownloads(): HasMany
    {
        return $this->hasMany(UserDownload::class);
    }
    
    public function readingProgress(): HasMany
    {
        return $this->hasMany(UserReadingProgress::class);
    }
    
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }
    
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }
    
    public function getCoverUrlAttribute()
    {
        return $this->cover_image ? Storage::url($this->cover_image) : '/images/default-cover.jpg';
    }
    
    public function incrementViews()
    {
        $this->increment('total_views');
    }
    
    public function incrementDownloads()
    {
        $this->increment('total_downloads');
    }
}