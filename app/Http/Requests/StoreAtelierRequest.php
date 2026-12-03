<?php

namespace App\Http\Requests;

use App\Models\Atelier;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreAtelierRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', Atelier::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'titre' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:20'],
            'date_atelier' => ['required', 'date'],
            'duree_minutes' => ['required', 'integer', 'min:15', 'max:480'],
            'places_max' => ['required', 'integer', 'min:1', 'max:100'],
            'est_ouvert' => ['nullable', 'boolean'],
            'niveau_id' => ['required', 'integer', 'exists:niveaux,id'],
            'competences' => ['nullable', 'array'],
            'competences.*' => ['integer', 'exists:competences,id'],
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
            'titre.required' => 'Le champ titre est obligatoire.',
            'titre.string' => 'Le titre doit être un texte.',
            'titre.max' => 'Le titre ne peut pas dépasser 255 caractères.',
            'description.required' => 'La description est obligatoire.',
            'description.min' => 'La description doit contenir au moins 20 caractères.',
            'date_atelier.required' => 'La date de l\'atelier est obligatoire.',
            'date_atelier.date' => 'La date de l\'atelier doit être une date valide.',
            'duree_minutes.required' => 'La durée de l\'atelier est obligatoire.',
            'duree_minutes.integer' => 'La durée doit être un nombre entier de minutes.',
            'duree_minutes.min' => 'La durée doit être d\'au moins 15 minutes.',
            'duree_minutes.max' => 'La durée ne peut pas dépasser 480 minutes.',
            'places_max.required' => 'Le nombre de places est obligatoire.',
            'places_max.integer' => 'Le nombre de places doit être un nombre entier.',
            'places_max.min' => 'Le nombre de places doit être d\'au moins 1.',
            'places_max.max' => 'Le nombre de places ne peut pas dépasser 100.',
            'est_ouvert.boolean' => 'Le champ ouvert doit être vrai ou faux.',
            'niveau_id.required' => 'Le niveau de l\'atelier est obligatoire.',
            'niveau_id.integer' => 'Le niveau doit être un identifiant entier.',
            'niveau_id.exists' => 'Le niveau sélectionné est invalide.',
            'competences.array' => 'Les compétences doivent être une liste d\'identifiants.',
            'competences.*.integer' => 'Chaque compétence doit être un identifiant entier.',
            'competences.*.exists' => 'Une compétence sélectionnée est invalide.',
        ];
    }
}