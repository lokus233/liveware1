<?php

namespace App\Models;
use App\Models\Producto;
use Illuminate\Database\Eloquent\Model;

class Tienda extends Model
{
    protected $fillable = [
        'nombre',
    ];


    public function productos(){
        return $this->hasMany(Producto::class);
    }
}

//Una tieneda puede tner muchos productos pero un producto pertenece a una tienda
