<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'wedding_id',
        'name',
        'image_path',
        'category',
        'caption',
    ];

    protected $appends = [
        'image_url',
    ];

    public function wedding()
    {
        return $this->belongsTo(Wedding::class);
    }

    public function getImageUrlAttribute(): string
    {
        return Wedding::publicFileUrl($this->image_path);
    }
}
