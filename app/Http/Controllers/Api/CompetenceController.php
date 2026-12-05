<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CompetenceResource;
use App\Models\Competence;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CompetenceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        $competences = Competence::withCount('ateliers')
            ->orderBy('nom')
            ->get();

        return CompetenceResource::collection($competences);
    }

    /**
     * Display the specified resource.
     */
    public function show(Competence $competence): CompetenceResource
    {
        return new CompetenceResource($competence->loadCount('ateliers'));
    }
}
