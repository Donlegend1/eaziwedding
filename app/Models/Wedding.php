<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Wedding extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'groom_name',
        'bride_name',
        'wedding_date',
        'wedding_time',
        'venue_name',
        'venue_address',
        'google_map_link',
        'invitation_message',
        'rsvp_deadline',
        'slug',
        'theme',
        'cover_photo',
        'is_published',
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(EventSchedule::class)->withDefault();
    }

    public function gallery(): HasMany
    {
        return $this->hasMany(Gallery::class);
    }
    
    public function weddingColor(): HasOne
    {
        return $this->hasOne(WeddingColor::class)->withDefault();
    }
}
