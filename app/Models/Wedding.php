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
        'groom_name',
        'bride_name',
        'groom_family',
        'bride_family',
        'wedding_date',
        'white_venue',
        'venue_lat',
        'venue_lng',
        'trad_venue',
        'trad_lat',
        'trad_lng',
        'trad_date',
        'cover_photo',
        'invitation_message',
        'slogan',
        'is_published',
        'plan'
        // Add other fields as necessary
    ];

    protected $casts = [
        'wedding_date' => 'date',
        'trad_date' => 'date',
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
        return $this->hasMany(EventSchedule::class);
    }

    public function gallery(): HasMany
    {
        return $this->hasMany(Gallery::class);
    }
    
    public function weddingColor(): HasOne
    {
        return $this->hasOne(WeddingColor::class)->withDefault();
    }

    public function coupleDetails(): HasOne
    {
        return $this->hasOne(CoupleDetail::class);
    }
}
