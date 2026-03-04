<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Observation extends Model
{
    use HasFactory;
      protected $fillable = [
        'asset_id',
        
        'observacion',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }
}
