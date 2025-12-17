<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateWeddingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'groom_name' => 'sometimes|string|max:255',
            'bride_name' => 'sometimes|string|max:255',
            'groom_family' => 'sometimes|string|max:255',
            'bride_family' => 'sometimes|string|max:255',
            'wedding_date' => 'sometimes|date',
            'venue_lat' => 'nullable|string|max:255',
            'venue_lng' => 'nullable|string|max:255',
            'trad_lat' => 'nullable|string|max:255',
            'trad_lng' => 'nullable|string|max:255',
            'white_venue' => 'sometimes|string|max:255',
            'trad_venue' => 'sometimes|string|max:255',
            'cover_photo' => 'sometimes|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'invitation_message' => 'sometimes|string|max:1000',
            'slogan' => 'sometimes|string|max:1000',
            // Add other fields as necessary
        ];
    }
}
