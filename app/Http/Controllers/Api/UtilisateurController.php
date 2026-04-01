<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UtilisateurController extends Controller
{
    // ── GET /api/v1/utilisateurs ──────────────────
    public function index()
    {
        $utilisateurs = Utilisateur::all();

        return response()->json([
            'status'  => true,
            'message' => 'Liste des utilisateurs',
            'total'   => $utilisateurs->count(),
            'data'    => $utilisateurs
        ], 200);
    }

    // ── POST /api/v1/utilisateurs ─────────────────
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'       => 'required|string|max:100',
            'prenom'    => 'required|string|max:100',
            'email'     => 'required|email|unique:utilisateurs,email',
            'password'  => 'required|string|min:8|confirmed',
            'telephone' => 'nullable|string|max:20',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $utilisateur = Utilisateur::create($validated);

        return response()->json([
            'status'  => true,
            'message' => 'Utilisateur créé avec succès',
            'data'    => $utilisateur
        ], 201);
    }

    // ── GET /api/v1/utilisateurs/{id} ─────────────
    public function show(string $id)
    {
        $utilisateur = Utilisateur::find($id);

        if (!$utilisateur) {
            return response()->json([
                'status'  => false,
                'message' => 'Utilisateur introuvable',
            ], 404);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Utilisateur trouvé',
            'data'    => $utilisateur
        ], 200);
    }

    // ── PUT /api/v1/utilisateurs/{id} ─────────────
    // Mise à jour complète
    public function update(Request $request, string $id)
{
    $utilisateur = Utilisateur::find($id);

    if (!$utilisateur) {
        return response()->json([
            'status'  => false,
            'message' => 'Utilisateur introuvable',
        ], 404);
    }

    // PATCH = mise à jour partielle, PUT = mise à jour complète
    $isPatch = $request->isMethod('patch');

    $rules = [
        'nom'       => $isPatch ? 'sometimes|string|max:100'  : 'required|string|max:100',
        'prenom'    => $isPatch ? 'sometimes|string|max:100'  : 'required|string|max:100',
        'email'     => [$isPatch ? 'sometimes' : 'required', 'email', Rule::unique('utilisateurs')->ignore($utilisateur->id)],
        'password'  => $isPatch ? 'sometimes|string|min:8|confirmed' : 'nullable|string|min:8|confirmed',
        'telephone' => 'nullable|string|max:20',
        'role'      => 'nullable|in:admin,user',
        'actif'     => 'nullable|boolean',
    ];

    $validated = $request->validate($rules);

    if (!empty($validated['password'])) {
        $validated['password'] = Hash::make($validated['password']);
    } else {
        unset($validated['password']);
    }

    $utilisateur->update($validated);

    return response()->json([
        'status'  => true,
        'message' => $isPatch ? 'Mise à jour partielle effectuée' : 'Mise à jour complète effectuée',
        'data'    => $utilisateur
    ], 200);
}

    // ── PATCH /api/v1/utilisateurs/{id} ──────────
    // Mise à jour partielle
    public function patch(Request $request, string $id)
    {
        $utilisateur = Utilisateur::find($id);

        if (!$utilisateur) {
            return response()->json([
                'status'  => false,
                'message' => 'Utilisateur introuvable',
            ], 404);
        }

        $validated = $request->validate([
            'nom'       => 'sometimes|string|max:100',
            'prenom'    => 'sometimes|string|max:100',
            'email'     => ['sometimes', 'email', Rule::unique('utilisateurs')->ignore($utilisateur->id)],
            'password'  => 'sometimes|string|min:8|confirmed',
            'telephone' => 'sometimes|nullable|string|max:20',
            'actif'     => 'sometimes|boolean',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        }

        $utilisateur->update($validated);

        return response()->json([
            'status'  => true,
            'message' => 'Utilisateur mis à jour partiellement',
            'data'    => $utilisateur
        ], 200);
    }

    // ── DELETE /api/v1/utilisateurs/{id} ─────────
    public function destroy(string $id)
    {
        $utilisateur = Utilisateur::find($id);

        if (!$utilisateur) {
            return response()->json([
                'status'  => false,
                'message' => 'Utilisateur introuvable',
            ], 404);
        }

        $utilisateur->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Utilisateur supprimé avec succès',
        ], 200);
    }
}
