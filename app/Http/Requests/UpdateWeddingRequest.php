<?php

namespace App\Http\Requests;

use App\Models\Wedding;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateWeddingRequest extends FormRequest
{
    public function authorize(): bool
    {
        $wedding = $this->resolvedWedding();

        return $wedding instanceof Wedding && $wedding->isOwnedBy($this->user());
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('slug')) {
            $this->merge(['slug' => Str::slug((string) $this->input('slug'))]);
        }

        if ($this->filled('whatsapp_phone')) {
            $this->merge([
                'whatsapp_phone' => Wedding::normalizeWhatsapp((string) $this->input('whatsapp_phone')),
            ]);
        }
    }

    public function rules(): array
    {
        $wedding = $this->resolvedWedding();

        return [
            'groom_name' => 'sometimes|string|max:255',
            'bride_name' => 'sometimes|string|max:255',
            'groom_family' => 'sometimes|string|max:255',
            'bride_family' => 'sometimes|string|max:255',
            'wedding_date' => 'sometimes|date',
            'wedding_time' => 'nullable|date_format:H:i',
            'venue_lat' => 'nullable|string|max:255',
            'venue_lng' => 'nullable|string|max:255',
            'trad_lat' => 'nullable|string|max:255',
            'trad_lng' => 'nullable|string|max:255',
            'white_venue' => 'sometimes|string|max:255',
            'trad_venue' => 'sometimes|string|max:255',
            'cover_photo' => 'sometimes|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'invitation_message' => 'sometimes|string|max:1000',
            'slogan' => 'sometimes|string|max:1000',
            'rsvp_deadline' => 'nullable|date',
            'whatsapp_phone' => ['nullable', 'regex:/^[0-9]{10,15}$/'],
            'slug' => [
                'sometimes',
                'string',
                'min:3',
                'max:80',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('weddings', 'slug')->ignore($wedding?->id),
                Rule::notIn(Wedding::reservedSlugs()),
            ],
        ];
    }

    private function resolvedWedding(): ?Wedding
    {
        $wedding = $this->route('wedding');

        if ($wedding instanceof Wedding) {
            return $wedding;
        }

        if (is_string($wedding) || is_numeric($wedding)) {
            return Wedding::where('slug', $wedding)
                ->orWhere('id', $wedding)
                ->first();
        }

        return null;
    }
}
