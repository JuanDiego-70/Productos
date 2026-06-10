<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Productos extends Model
{

    use HasFactory;

    protected $table = 'productos';

    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'stock',
        'imagen',
        'sku',
        'activo',
        'categoria_id',
    ];

    public function categoria(): BelongsTo {
        return $this->belongsTo(Categorias::class, 'categoria_id');
    }
}
