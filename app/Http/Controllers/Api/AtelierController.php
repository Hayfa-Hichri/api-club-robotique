<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\IndexAtelierRequest;
use App\Http\Requests\StoreAtelierRequest;
use App\Http\Requests\UpdateAtelierRequest;
use App\Http\Resources\AtelierResource;
use App\Models\Atelier;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;

class AtelierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(IndexAtelierRequest $request): AnonymousResourceCollection
    {
        $perPage = (int) ($request->validated('per_page') ?? 10);

        $ateliers = Atelier::with('user', 'niveau', 'competences')
            ->when($request->validated('niveau'), fn (Builder $query, string $slug) => $query->filtreNiveau($slug))
            ->when($request->validated('competence'), fn (Builder $query, string $slug) => $query->filtreCompetence($slug))
            ->orderByDesc('date_atelier')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        return AtelierResource::collection($ateliers);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAtelierRequest $request): JsonResponse
    {
        $validated = $request->validated();

        if ($request->has('est_ouvert')) {
            $validated['est_ouvert'] = $request->boolean('est_ouvert');
        }

        $atelier = $request->user()->ateliers()->create(Arr::except($validated, ['competences']));
        $atelier->competences()->sync($validated['competences'] ?? []);

        return (new AtelierResource($atelier->load('user', 'niveau', 'competences')))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Atelier $atelier): AtelierResource
    {
        return new AtelierResource($atelier->load('user', 'niveau', 'competences'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAtelierRequest $request, Atelier $atelier): AtelierResource
    {
        $validated = $request->validated();

        if ($request->has('est_ouvert')) {
            $validated['est_ouvert'] = $request->boolean('est_ouvert');
        }

        $atelier->update(Arr::except($validated, ['competences']));
        $atelier->competences()->sync($validated['competences'] ?? []);

        return new AtelierResource($atelier->load('user', 'niveau', 'competences'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Atelier $atelier): Response
    {
        Gate::authorize('delete', $atelier);

        $atelier->delete();

        return response()->noContent();
    }
}