<?php

namespace App\Http\Controllers;

use App\Models\Recette;
use Illuminate\Http\Request;

class RecetteController extends Controller
{
    /**
     * Liste des recettes
     */
    public function index()
    {
        $data = Recette::all();

        return response()->json([
            'status' => 200,
            'data' => $data,
        ], 200);
    }

    /**
     * Ajouter une recette
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'ingredients' => 'required|string',
            'image' => 'nullable|string',
            'etapes' => 'required|string',
        ]);

        $recette = Recette::create($validated);

        return response()->json([
            'status' => 201,
            'message' => 'Recette enregistre'
        ], 201);
    }

    /**
     * Afficher une recette
     */
    public function show(int $id)
    {
        $recette = Recette::find($id);

        if (! $recette) {
            return response()->json([
                'status' => 404,
                'message' => 'Recette introuvable',
            ], 404);
        }

        return response()->json([
            'status' => 404,
            'data' => $recette
        ], 200);
    }

    /**
     * Modifier unz recette
     */
    public function update(Request $request, int $id)
    {
        $recette = Recette::find($id);

        if (!$recette) {
            return response()->json([
                'status' => 404,
                'message' => 'Recette introuvable'
            ], 404);
        }

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'ingredients' => 'required|string',
            'image' => 'nullable|string',
            'etapes' => 'required|string',
        ]);

        $recette->update($validated);

        return response()->json([
            'status' => 200,
            'message' => 'Recette modifiée'
        ], 200);
    }

    /**
     * Supprimer une recette
     */
    public function destroy(int $id)
    {
        $recette = Recette::find($id);

        if (!$recette) {
            return response()->json([
                'status' => 404,
                'message' => 'Recette introuvable'
            ], 404);
        }

        $recette->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Recette supprimée'
        ], 200);
    }
}
