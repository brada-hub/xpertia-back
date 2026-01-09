<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClientRequest;
use App\Http\Requests\UpdateClientRequest;
use App\Http\Resources\ClientResource;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 20);
        $search = $request->input('search');

        $query = Client::query();

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('company', 'LIKE', "%{$search}%");
            });
        }

        $clients = $query->orderBy('company', 'ASC')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => [
                'clients' => ClientResource::collection($clients)->resolve(),
                'pagination' => [
                    'current_page' => $clients->currentPage(),
                    'last_page' => $clients->lastPage(),
                    'per_page' => $clients->perPage(),
                    'total' => $clients->total(),
                ]
            ]
        ]);
    }

    public function store(StoreClientRequest $request)
    {
        $client = Client::create($request->validated());
        return response()->json([
            'success' => true,
            'message' => 'Cliente creado correctamente',
            'data' => new ClientResource($client)
        ]);
    }

    public function show(Client $client)
    {
        return response()->json([
            'success' => true,
            'data' => new ClientResource($client->loadCount('projects'))
        ]);
    }

    public function update(UpdateClientRequest $request, Client $client)
    {
        $client->update($request->validated());
        return response()->json([
            'success' => true,
            'message' => 'Cliente actualizado',
            'data' => new ClientResource($client)
        ]);
    }

    public function destroy(Client $client)
    {
        if ($client->projects()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'No se puede eliminar un cliente con proyectos asociados'
            ], 422);
        }

        $client->delete();
        return response()->json([
            'success' => true,
            'message' => 'Cliente eliminado'
        ]);
    }
}
