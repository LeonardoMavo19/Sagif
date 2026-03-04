<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'asset_id',
        'condicion_fisica',
        'estado',
        'para',
        'numero_reporte',
        'diagnostico',
    ];

    // Relaciones
    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }
}
