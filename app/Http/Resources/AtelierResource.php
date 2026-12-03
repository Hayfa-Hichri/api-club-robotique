<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AtelierResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'titre' => $this->titre,
            'description' => $this->description,
            'date_atelier' => $this->date_atelier?->toIso8601String(),
            'duree_minutes' => $this->duree_minutes,
            'places_max' => $this->places_max,
            'est_ouvert' => $this->est_ouvert,
            'auteur' => $this->whenLoaded('user', fn () => $this->user->name),
            'niveau' => new NiveauResource($this->whenLoaded('niveau')),
            'competences' => CompetenceResource::collection($this->whenLoaded('competences')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}