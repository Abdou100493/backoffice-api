<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\User; // pour l’apporteur éventuel

class ClientController extends Controller
{
    // Liste tous les clients
    public function index()
    {
        return response()->json(Client::with('user','apporteur')->get(), 200);
    }

    // Créer un nouveau client
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'apporteur_id' => 'nullable|exists:users,id',
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:255',
            'ville' => 'nullable|string|max:100',
        ]);

        $client = Client::create($request->all());

        return response()->json($client->load('user','apporteur'), 201);
    }

    // Afficher un client spécifique
    public function show($id)
    {
        $client = Client::with('user','apporteur')->find($id);
        if (!$client) return response()->json(['message' => 'Client non trouvé'], 404);
        return response()->json($client, 200);
    }

    // Mettre à jour un client
    public function update(Request $request, $id)
    {
        $client = Client::find($id);
        if (!$client) return response()->json(['message' => 'Client non trouvé'], 404);

        $request->validate([
            'user_id' => 'sometimes|exists:users,id',
            'apporteur_id' => 'nullable|exists:users,id',
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:255',
            'ville' => 'nullable|string|max:100',
        ]);

        $client->update($request->all());

        return response()->json($client->load('user','apporteur'), 200);
    }

    // Supprimer un client
    public function destroy($id)
    {
        $client = Client::find($id);
        if (!$client) return response()->json(['message' => 'Client non trouvé'], 404);

        $client->delete();

        return response()->json(['message' => 'Client supprimé'], 200);
    }
}
