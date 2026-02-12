<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Tienda;
use App\Models\Proveedore;
use App\Models\Producto;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crear usuario de prueba
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Crear 2 tiendas
        $tienda1 = Tienda::create(['nombre' => 'Tienda A']);
        $tienda2 = Tienda::create(['nombre' => 'Tienda B']);

        // Crear 2 proveedores
        $proveedor1 = Proveedore::create([
            'nombre' => 'Proveedor X',
            'telefono' => '123456789',
            'email' => 'proveedorx@example.com',
        ]);

        $proveedor2 = Proveedore::create([
            'nombre' => 'Proveedor Y',
            'telefono' => '987654321',
            'email' => 'proveedory@example.com',
        ]);

        // Crear 1 producto asociado a la primera tienda y primer proveedor
        Producto::create([
            'nombre' => 'Producto Demo',
            'descripcion' => 'Este es un producto de prueba',
            'precio' => 99.99,
            'tienda_id' => $tienda1->id,
            'proveedore_id' => $proveedor1->id,
        ]);
    }
}


//php artisan make:livewire pages::[nombre].index
//php artisan db:seed
//php artisan make:model [nombre] -a
//php artisan storage:link
// storage/app/public
