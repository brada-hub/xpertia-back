<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Personnel extends Model
{
    protected $table = 'personnel';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'position',
        'status',
    ];

    public function projects()
    {
        return $this->belongsToMany(Project::class, 'project_personnel')
                    ->withPivot('role', 'assigned_at')
                    ->withTimestamps();
    }
}
