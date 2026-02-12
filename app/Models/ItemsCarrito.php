<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ItemsCarrito extends Model
{
    /** @use HasFactory<\Database\Factories\ItemsCarritoFactory> */
    use HasFactory;

    public function productos () : HasMany{
        return $this->hasMany(Producto::class);
    }

    public function carritos () : HasMany{
        return $this->hasMany(Carrito::class);
    }
}
