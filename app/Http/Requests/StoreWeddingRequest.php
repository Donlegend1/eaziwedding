<?php

namespace App\Http\Requests;

use App\Models\Wedding;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreWeddingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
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

        if ($this->filled('venue_name') && !$this->filled('white_venue')) {
            $this->merge(['white_venue' => $this->input('venue_name')]);
        }
    }

    public function rules(): array
    {
        return [
            'groom_name' => ['required', 'string', 'max:255'],
            'bride_name' => ['required', 'string', 'max:255'],
            'wedding_date' => ['required', 'date'],
            'wedding_time' => ['nullable', 'date_format:H:i'],
            'white_venue' => ['nullable', 'string', 'max:255'],
            'invitation_message' => ['nullable', 'string'],
            'slogan' => ['nullable', 'string', 'max:1000'],
            'rsvp_deadline' => ['nullable', 'date', 'after_or_equal:today'],
            'slug' => [
                'nullable',
                'string',
                'min:3',
                'max:80',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('weddings', 'slug'),
                Rule::notIn(Wedding::reservedSlugs()),
            ],
            'whatsapp_phone' => ['nullable', 'regex:/^[0-9]{10,15}$/'],
            'cover_photo' => ['nullable', 'image', 'max:2048'],
        ];
    }
}
