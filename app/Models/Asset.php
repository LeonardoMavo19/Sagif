<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    use HasFactory;

    protected $fillable = [
        'marca',
        'modelo',
        'etiqueta',
        'serial',
        'so',
        'numero_reporte',
        'cap_dd',
        'memoria_ram',
        'procesador',
        'mac_address',
    ];

    // Relaciones
    public function maintenances()
    {
        return $this->hasMany(Maintenance::class);
    }


    public function inventories()
    {
        return $this->hasMany(Inventory::class);
    }

    public function locations()
    {
        return $this->hasMany(Location::class);
    }

    public function responsibles()
    {
        return $this->hasMany(Responsible::class);
    }

    public function analyst()
    {
        return $this->belongsTo(Analyst::class);
    }

    public function observations()
    {
        return $this->hasMany(Observation::class);
    }

    public function analysts()
    {
        return $this->hasMany(Analyst::class);
    }
}
