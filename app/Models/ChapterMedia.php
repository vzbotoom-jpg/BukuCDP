<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ChapterMedia extends Model
{
    protected $fillable = [
        'chapter_id', 'type', 'file_path', 'embed_url', 
        'caption', 'description', 'position'
    ];
    
    public function chapter(): BelongsTo
    {
        return $this->belongsTo(Chapter::class);
    }
    
    public function getFileUrlAttribute()
    {
        if ($this->embed_url) {
            return $this->embed_url;
        }
        
        return $this->file_path ? Storage::url($this->file_path) : null;
    }
    
    public function getMediaHtmlAttribute()
    {
        if ($this->type === 'image') {
            return '<img src="' . $this->file_url . '" alt="' . e($this->caption) . '" class="max-w-full h-auto rounded-lg my-4">';
        }
        
        if ($this->type === 'video') {
            if ($this->embed_url) {
                // YouTube embed
                if (strpos($this->embed_url, 'youtube.com') || strpos($this->embed_url, 'youtu.be')) {
                    $embedId = $this->getYouTubeId();
                    return '<div class="aspect-video my-4"><iframe src="https://www.youtube.com/embed/' . $embedId . '" class="w-full h-full rounded-lg" frameborder="0" allowfullscreen></iframe></div>';
                }
            }
            return '<video controls class="w-full rounded-lg my-4"><source src="' . $this->file_url . '"></video>';
        }
        
        return '';
    }
    
    private function getYouTubeId()
    {
        preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $this->embed_url, $matches);
        return $matches[1] ?? '';
    }
}