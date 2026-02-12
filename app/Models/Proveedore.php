<?php

namespace App\Models;
use App\Models\Producto;
use Illuminate\Database\Eloquent\Model;

class Proveedore extends Model
{
    protected $fillable = [
        'nombre',
        'telefono',
        'email',
    ];

    public function productos(){
        return $this->hasMany(Producto::class);
    }
}
