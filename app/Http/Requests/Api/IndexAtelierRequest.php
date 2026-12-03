<?php

namespace App\Http\Requests\Api;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class IndexAtelierRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
            'niveau' => ['nullable', 'string', 'exists:niveaux,slug'],
            'competence' => ['nullable', 'string', 'exists:competences,slug'],
        ];
    }

    /**
     * Get the French validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'per_page.integer' => 'Le nombre d\'ateliers par page doit être un nombre entier.',
            'per_page.min' => 'Le nombre d\'ateliers par page doit être d\'au moins 1.',
            'per_page.max' => 'Le nombre d\'ateliers par page ne peut pas dépasser 50.',
            'niveau.exists' => 'Le niveau sélectionné est invalide.',
            'competence.exists' => 'La compétence sélectionnée est invalide.',
        ];
    }
}