<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MascotaMMM extends Model
{
    use HasFactory;

    protected $table = 'mascotas';
    protected $fillable = ['user_id', 'nombre', 'descripcion', 'tipo', 'publica', 'megusta']; //El campo id no es necesario porque Laravel maneja automáticamente el campo id como clave primaria autoincremental.

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
