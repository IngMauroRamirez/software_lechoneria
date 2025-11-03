<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class listado_productos extends Model
{
    protected $table = 'listado_productos';

    public function inventario_productos()
    {
        return $this->hasMany(inventario_productos::class, 'id_producto');
    }
}
