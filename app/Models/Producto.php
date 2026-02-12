<?php

namespace App\Models;
use App\Models\Tienda;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'imagen',
        'tienda_id',
        'proveedore_id',
    ];

    public function tienda(){
        return $this->belongsTo(Tienda::class);
    }
    public function proveedor()
    {
        return $this->belongsTo(Proveedore::class, 'proveedore_id');
    }
}
// Un producto pertenece a una tienda y a un proveedor
