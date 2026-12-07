<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'wedding_id',
        'title',
        'description',
        'time',
        'created_by' 
    ];

    public function wedding()
    {
        return $this->belongsTo(Wedding::class);
    }
}
