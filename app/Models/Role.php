<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'is_active',
    ];

    /**
     * Get the analysts associated with this role.
     */
    public function analysts()
    {
        return $this->belongsToMany(Analyst::class, 'analyst_roles');
    }

    /**
     * Get the analyst roles for this role.
     */
    public function analystRoles()
    {
        return $this->hasMany(AnalystRole::class);
    }

    /**
     * Get the permissions associated with this role.
     */
    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'role_permissions');
    }
}
