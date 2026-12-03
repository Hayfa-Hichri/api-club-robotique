<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Atelier extends Model
{
    /** @use HasFactory<\Database\Factories\AtelierFactory> */
    use HasFactory;

    protected $fillable = [
        'titre',
        'description',
        'date_atelier',
        'duree_minutes',
        'places_max',
        'est_ouvert',
        'niveau_id',
    ];

    protected function casts(): array
    {
        return [
            'date_atelier' => 'date',
            'duree_minutes' => 'integer',
            'places_max' => 'integer',
            'est_ouvert' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function niveau(): BelongsTo
    {
        return $this->belongsTo(Niveau::class);
    }

    public function competences(): BelongsToMany
    {
        return $this->belongsToMany(Competence::class)->withTimestamps();
    }
}