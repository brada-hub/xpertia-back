<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePersonnelRequest;
use App\Http\Requests\UpdatePersonnelRequest;
use App\Http\Resources\PersonnelResource;
use App\Models\Personnel;
use Illuminate\Http\Request;

class PersonnelController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 20);
        $search = $request->input('search');
        $status = $request->input('status');

        $query = Personnel::query();

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('position', 'LIKE', "%{$search}%");
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        $personnel = $query->orderBy('name', 'ASC')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => [
                'personnel' => PersonnelResource::collection($personnel)->resolve(),
                'pagination' => [
                    'current_page' => $personnel->currentPage(),
                    'last_page' => $personnel->lastPage(),
                    'per_page' => $personnel->perPage(),
                    'total' => $personnel->total(),
                ]
            ]
        ]);
    }

    public function store(StorePersonnelRequest $request)
    {
        $person = Personnel::create($request->validated());
        return response()->json([
            'success' => true,
            'message' => 'Personal registrado correctamente',
            'data' => new PersonnelResource($person)
        ]);
    }

    public function show(Personnel $personnel)
    {
        return response()->json([
            'success' => true,
            'data' => new PersonnelResource($personnel)
        ]);
    }

    public function update(UpdatePersonnelRequest $request, Personnel $personnel)
    {
        $personnel->update($request->validated());
        return response()->json([
            'success' => true,
            'message' => 'Información de personal actualizada',
            'data' => new PersonnelResource($personnel)
        ]);
    }

    public function destroy(Personnel $personnel)
    {
        if ($personnel->projects()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'No se puede eliminar personal asignado a proyectos activos'
            ], 422);
        }

        $personnel->delete();
        return response()->json([
            'success' => true,
            'message' => 'Personal eliminado'
        ]);
    }
}
