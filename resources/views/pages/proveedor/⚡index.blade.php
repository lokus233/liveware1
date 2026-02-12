<?php

use Livewire\Component;
use App\Models\Proveedore;
use Livewire\Attributes\Validate;
use Livewire\Attributes\Computed;

new class extends Component
{
    public ?Proveedore $proveedore = null;

    #[Validate('required|string|max:255')]
    public string $nombre = '';


    #[Validate('required|string|max:255')]
    public string $telefono = '';


    #[Validate('required|string|max:255')]
    public string $email = '';


    public bool $ver = false;
    public bool $esEditar = '';


    #[Computed]
    public function proveedores(){
        return Proveedore::all();
    }

    public function editar($id){
        $proveedore = Proveedore::find($id);

        if($proveedore !== null){
            $this->proveedore = $proveedore;
            $this->nombre = $proveedore->nombre;
            $this->telefono = $proveedore->telefono;
            $this->email = $proveedore->email;
            $this->ver = true;
            $this->esEditar = true;
    }
}

    public function createUpdate(){
        $this->validate();
        if($this->proveedore === null){
            Proveedore::create([
                'nombre' => $this->nombre,
                'telefono'=> $this->telefono,
                'email'=>$this->email,
            ]);
        }else{
            $this->proveedore->nombre = $this->nombre;
            $this->proveedore->telefono = $this->telefono;
            $this->proveedore->email = $this->email;
            $this->proveedore->save();
        }
        $this->resetFormulario();
    }







    };
?>

<div>
    {{-- Walk as if you are kissing the Earth with your feet. - Thich Nhat Hanh --}}
</div>
