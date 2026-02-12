<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ListaCompra extends Model
{
    /** @use HasFactory<\Database\Factories\ListaCompraFactory> */
    use HasFactory;

    protected $fillable = ['nombre_lista', 'descripcion', 'es_favorita'];

    public function user() : BelongsTo{
        return $this->belongsTo(User::class, 'id_user');
    }
}
