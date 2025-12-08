<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'content',
        'status',
        'published_at'
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($post) {
            if(empty($post->slug)) {
                $post->slug = Str::slug($post->title);
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // hanya post yang di published
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
                    ->wherenotNull('published_at')
                    ->where('published_at', '<=', now());
    }

    /**
     * Scope: Hanya draft
     */
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    /**
     * Accessor: Excerpt dari content
     */
    public function getExcerptAttribute(): string 
    {
        return Str::limit(strip_tags($this->content), 150);
    }
    
    public function publish(): void 
    {
        $this->update([
            'status' => 'published',
            'published_at' => now(),
        ]);
    }

}
