<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CoupleDetail extends Model
{
    use HasFactory;

    protected $table = 'couple_details';

    protected $fillable = [
        'wedding_id',
        'bride_bio',
        'bride_image',
        'groom_bio',
        'groom_image',
        'love_story',
        'hashtage',
    ];

    protected $casts = [
        'love_story' => 'array', 
    ];

    public function wedding()
    {
        return $this->belongsTo(Wedding::class);
    }
}
