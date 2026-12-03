<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\NiveauResource;
use App\Models\Niveau;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class NiveauController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        $niveaux = Niveau::withCount('ateliers')
            ->orderBy('nom')
            ->get();

        return NiveauResource::collection($niveaux);
    }

    /**
     * Display the specified resource.
     */
    public function show(Niveau $niveau): NiveauResource
    {
        return new NiveauResource(
            $niveau->loadCount('ateliers')
        );
    }
}