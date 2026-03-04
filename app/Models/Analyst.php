<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Asset;
use App\Models\Role;

class Analyst extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'analyst';

    protected $fillable = [
        'indicador',
        'firma',
        'clave',
        'nombre',
        'email',
        'gerencia',
        'registro_inicio_sesion',
    ];

    protected $hidden = [
        'clave',
        'remember_token',
    ];

    protected $casts = [
        'registro_inicio_sesion' => 'datetime',
    ];

    // Relaciones
    public function assets()
    {
        return $this->hasMany(Asset::class);
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'analyst_roles', 'analyst_id', 'role_id');
    }

    /**
     * Get the password for authentication.
     */
    public function getAuthPassword()
    {
        return $this->clave;
    }

    /**
     * Get the column name for the "remember me" token.
     */
    public function getRememberTokenName()
    {
        return null; // Disable remember tokens for analysts
    }

    /**
     * Get the name of the unique identifier for the user.
     */
    public function getAuthIdentifierName()
    {
        return 'indicador';
    }

    /**
     * Get the unique identifier for the user.
     */
    public function getAuthIdentifier()
    {
        return $this->indicador;
    }

    /**
     * Check if the analyst has a specific permission.
     */
    public function hasPermission($permission)
    {
        return $this->roles()->whereHas('permissions', function ($query) use ($permission) {
            $query->where('name', $permission);
        })->exists();
    }
}
