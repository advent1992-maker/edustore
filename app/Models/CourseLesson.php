<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseLesson extends Model
{
    protected $fillable = [
        'product_id',
        'title',
        'video_url',
        'tryout_file',
        'content',
        'sort_order',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Helper otomatis mengubah URL YouTube biasa/pendek menjadi URL Embed untuk iframe
    public function getEmbedVideoUrlAttribute(): ?string
    {
        if (!$this->video_url) {
            return null;
        }

        if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $this->video_url, $matches)) {
            return 'https://www.youtube.com/embed/' . $matches[1] . '?rel=0';
        }

        return $this->video_url;
    }
}
