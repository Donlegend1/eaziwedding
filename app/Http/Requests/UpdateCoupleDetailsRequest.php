<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCoupleDetailsRequest extends FormRequest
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
            'bride_bio'    => 'nullable|string',
            'bride_image'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120', // max 5MB
            'groom_bio'    => 'nullable|string',
            'groom_image'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'love_story'   => 'nullable|array',
            'love_story.*.title' => 'required_with:love_story|string|max:255',
            'love_story.*.desc'  => 'required_with:love_story|string',
            'hashtage'     => 'nullable|string|max:255|unique:couple_details,hashtage,' . $this->route('wedding'),
        ];
    }
}
