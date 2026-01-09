<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'type' => $this->type,
            'description' => $this->description,
            'client_id' => $this->client_id,
            'client_company' => $this->client->company ?? 'N/A',
            'client_name' => $this->client->name ?? 'N/A',
            'status' => $this->status,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'budget' => $this->budget,
            'observations' => $this->observations,
            'created_at' => $this->created_at,
            'personnel' => $this->whenLoaded('personnel', function() {
                return $this->personnel->map(function($p) {
                    return [
                        'id' => $p->id,
                        'name' => $p->name,
                        'role' => $p->pivot->role ?? $p->position,
                    ];
                });
            }),
        ];
    }
}
