<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vendeur;
use App\Models\User;

class VendeurController extends Controller
{
    // Liste tous les vendeurs
    public function index()
    {
        return response()->json(Vendeur::with('user','apporteur')->get(), 200);
    }

    // Créer un nouveau vendeur
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'apporteur_id' => 'nullable|exists:users,id',
            'telephone' => 'nullable|string|max:20',
            'entreprise' => 'nullable|string|max:255',
            'secteur' => 'nullable|string|max:100',
        ]);

        $vendeur = Vendeur::create($request->all());

        return response()->json($vendeur->load('user','apporteur'), 201);
    }

    // Afficher un vendeur spécifique
    public function show($id)
    {
        $vendeur = Vendeur::with('user','apporteur')->find($id);
        if (!$vendeur) return response()->json(['message' => 'Vendeur non trouvé'], 404);
        return response()->json($vendeur, 200);
    }

    // Mettre à jour un vendeur
    public function update(Request $request, $id)
    {
        $vendeur = Vendeur::find($id);
        if (!$vendeur) return response()->json(['message' => 'Vendeur non trouvé'], 404);

        $request->validate([
            'user_id' => 'sometimes|exists:users,id',
            'apporteur_id' => 'nullable|exists:users,id',
            'telephone' => 'nullable|string|max:20',
            'entreprise' => 'nullable|string|max:255',
            'secteur' => 'nullable|string|max:100',
        ]);

        $vendeur->update($request->all());

        return response()->json($vendeur->load('user','apporteur'), 200);
    }

    // Supprimer un vendeur
    public function destroy($id)
    {
        $vendeur = Vendeur::find($id);
        if (!$vendeur) return response()->json(['message' => 'Vendeur non trouvé'], 404);

        $vendeur->delete();

        return response()->json(['message' => 'Vendeur supprimé'], 200);
    }
}
