<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Cviebrock\EloquentSluggable\Sluggable;

class Category extends Model
{
    use Sluggable;
    
    protected $fillable = ['name', 'slug', 'description', 'icon'];
    
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'name'
            ]
        ];
    }
    
    public function books(): HasMany
    {
        return $this->hasMany(Book::class);
    }
    
    public function getBookCountAttribute()
    {
        return $this->books()->where('status', 'published')->count();
    }
}