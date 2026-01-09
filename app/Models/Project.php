<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'name',
        'type',
        'description',
        'client_id',
        'status',
        'start_date',
        'end_date',
        'budget',
        'observations',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function personnel()
    {
        return $this->belongsToMany(Personnel::class, 'project_personnel')
                    ->withPivot('role', 'assigned_at')
                    ->withTimestamps();
    }

    /**
     * Scope for filtering projects
     */
    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? null, function ($query, $search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
            });
        })->when($filters['status'] ?? null, function ($query, $status) {
            $query->where('status', $status);
        })->when($filters['client_id'] ?? null, function ($query, $clientId) {
            $query->where('client_id', $clientId);
        });
    }

    /**
     * Scope for getting status statistics
     */
    public function scopeGetStats($query)
    {
        return $query->selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN status = 'planning' THEN 1 ELSE 0 END) as planning_count,
            SUM(CASE WHEN status = 'development' THEN 1 ELSE 0 END) as development_count,
            SUM(CASE WHEN status = 'testing' THEN 1 ELSE 0 END) as testing_count,
            SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_count,
            SUM(CASE WHEN status = 'paused' THEN 1 ELSE 0 END) as paused_count,
            SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_count
        ");
    }
}
