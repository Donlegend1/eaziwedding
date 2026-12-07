<?php

namespace App\Models;

use App\Enums\payment\PaymentStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Wedding extends Model
{
    use HasFactory;

    protected $fillable = [
        'groom_name',
        'user_id',
        'bride_name',
        'groom_family',
        'bride_family',
        'wedding_date',
        'wedding_time',
        'white_venue',
        'venue_name',
        'venue_lat',
        'venue_lng',
        'trad_venue',
        'trad_lat',
        'trad_lng',
        'trad_date',
        'cover_photo',
        'invitation_message',
        'slogan',
        'slug',
        'rsvp_deadline',
        'whatsapp_phone',
    ];

    protected $casts = [
        'wedding_date' => 'date',
        'trad_date' => 'date',
        'rsvp_deadline' => 'date',
    ];

    protected $appends = [
        'cover_photo_url',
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

    public function rsvps(): HasMany
    {
        return $this->hasMany(Rsvp::class);
    }

    public function weddingCard(): HasOne
    {
        return $this->hasOne(WeddingCard::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function isOwnedBy(?User $user): bool
    {
        return $user !== null && (int) $this->user_id === (int) $user->id;
    }

    public function isPaid(): bool
    {
        return $this->payment_status === PaymentStatus::SUCCESS->value;
    }

    public function isExpired(): bool
    {
        if (($this->plan ?? 'basic') !== 'basic' || !$this->wedding_date) {
            return false;
        }

        return now()->greaterThan($this->wedding_date->copy()->addDays(3));
    }

    public function isPubliclyVisible(): bool
    {
        return (bool) $this->is_published && !$this->isExpired();
    }

    public function getCoverPhotoUrlAttribute(): string
    {
        return self::publicFileUrl($this->cover_photo);
    }

    public static function publicFileUrl(?string $path, string $fallback = 'images/default-banner.webp'): string
    {
        if (!$path) {
            return asset($fallback);
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return asset(ltrim($path, '/'));
    }

    public static function reservedSlugs(): array
    {
        return [
            'admin', 'login', 'register', 'logout', 'home', 'user', 'users',
            'weddings', 'wedding', 'payments', 'contact', 'about', 'faq',
            'sitemap', 'api', 'storage', 'uploads', 'password', 'email',
            'verify', 'billing', 'terms', 'privacy', 'gallery', 'rsvp',
        ];
    }

    public static function normalizeWhatsapp(?string $phone): ?string
    {
        if (!$phone) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '0') && strlen($digits) === 11) {
            $digits = '234'.substr($digits, 1);
        }

        return $digits;
    }

    public static function makeUniqueSlug(?string $custom, string $groom, string $bride, mixed $date, ?int $ignoreId = null): string
    {
        $datePart = Carbon::parse($date)->format('Y-m-d');
        $base = $custom
            ? Str::slug($custom)
            : Str::slug($groom).'-and-'.Str::slug($bride).'-'.$datePart;

        if ($base === '') {
            $base = 'wedding-'.$datePart;
        }

        if (in_array($base, self::reservedSlugs(), true)) {
            $base .= '-page';
        }

        $slug = $base;
        $suffix = 2;

        while (
            self::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
