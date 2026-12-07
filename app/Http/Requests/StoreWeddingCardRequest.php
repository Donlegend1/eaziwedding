<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreWeddingCardRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'theme' => ['required', 'string', 'in:signature,geometric,magnolia,lily,lavender,vintage'],
            'invitation_text' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
