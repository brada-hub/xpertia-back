<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 20);
        $query = Project::with('client')->filter($request->all());

        if ($request->has('stats')) {
            return response()->json([
                'success' => true,
                'data' => Project::getStats()->first()
            ]);
        }

        $projects = $query->orderBy('created_at', 'DESC')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => [
                'projects' => ProjectResource::collection($projects)->resolve(),
                'stats' => $request->has('include_stats') ? Project::getStats()->first() : null,
                'pagination' => [
                    'current_page' => $projects->currentPage(),
                    'last_page' => $projects->lastPage(),
                    'per_page' => $projects->perPage(),
                    'total' => $projects->total(),
                ]
            ]
        ]);
    }

    public function store(StoreProjectRequest $request)
    {
        $project = Project::create($request->validated());
        return response()->json([
            'success' => true,
            'message' => 'Proyecto creado correctamente',
            'data' => new ProjectResource($project)
        ]);
    }

    public function show(Project $project)
    {
        return response()->json([
            'success' => true,
            'data' => new ProjectResource($project->load(['client', 'personnel']))
        ]);
    }

    public function update(UpdateProjectRequest $request, Project $project)
    {
        $project->update($request->validated());

        if ($request->has('personnel_id') && $request->has('role')) {
            $project->personnel()->attach($request->personnel_id, [
                'role' => $request->role,
                'assigned_at' => now()
            ]);
        }

        if ($request->has('unassign_personnel_id')) {
            $project->personnel()->detach($request->unassign_personnel_id);
        }

        return response()->json([
            'success' => true,
            'message' => 'Proyecto actualizado correctamente',
            'data' => new ProjectResource($project->load('client'))
        ]);
    }

    public function destroy(Project $project)
    {
        $project->delete();
        return response()->json([
            'success' => true,
            'message' => 'Proyecto eliminado correctamente'
        ]);
    }
}
