<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Direccion extends Model
{
    /** @use HasFactory<\Database\Factories\DireccionFactory> */
    use HasFactory;

    /*Los campos que se deben introducir en el modelo*/
    protected $fillable = [

    ];

    public function user(): BelongsTo{
        return $this->belongsTo(User::class);
    }
}
