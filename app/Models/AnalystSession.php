<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnalystSession extends Model
{
    use HasFactory;

    protected $table = 'analyst_sessions';

    protected $fillable = [
        'analyst_id',
        'login_at',
    ];

    protected $casts = [
        'login_at' => 'datetime',
    ];

    /**
     * Relación con el analista
     */
    public function analyst()
    {
        return $this->belongsTo(Analyst::class, 'analyst_id');
    }
}
