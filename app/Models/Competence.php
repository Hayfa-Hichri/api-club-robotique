<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Competence extends Model
{
    /** @use HasFactory<\Database\Factories\CompetenceFactory> */
    use HasFactory;

    protected $fillable = [
        'nom',
        'slug',
    ];

    public function ateliers(): BelongsToMany
    {
        return $this->belongsToMany(Atelier::class)->withTimestamps();
    }
}