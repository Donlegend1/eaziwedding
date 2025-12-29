<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddLoveStoryRequest extends FormRequest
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
            'stories' => ['required', 'array', 'min:1'],

            'stories.*.title' => ['required', 'string', 'max:255'],
            'stories.*.date' => ['required', 'date'],
            'stories.*.description' => ['required', 'string', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'stories.required' => 'At least one love story is required.',
            'stories.array' => 'Stories must be sent as an array.',

            'stories.*.title.required' => 'Each love story must have a title.',
            'stories.*.date.required' => 'Each love story must have a date.',
            'stories.*.description.required' => 'Each love story must have a description.',
        ];
    }
}
