<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UnidadProductoServicio extends Model
{
    public function producto(){
        return $this->hasMany(Productos::class);
    }
}
