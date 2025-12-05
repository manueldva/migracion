<?php

namespace App\Livewire\Clients;

use App\Models\Client;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Rule;
use Livewire\Component;

#[Layout('components.layouts.app')]
class Create extends Component
{
    #[Rule('required|min:3')]
    public $name = '';

    #[Rule('nullable|string')]
    public $business_name = '';

    #[Rule('nullable|string')]
    public $tax_id = '';

    #[Rule('nullable|string')]
    public $address = '';

    #[Rule('nullable|string')]
    public $city = '';

    #[Rule('nullable|string')]
    public $phone = '';

    #[Rule('nullable|email')]
    public $email = '';

    #[Rule('nullable|string')]
    public $notes = '';

    public function save()
    {
        $this->validate();

        if (!auth()->user()->tenant_id) {
            $this->addError('name', 'Error crítico: El usuario no tiene una empresa asignada. Contacte al soporte.');
            return;
        }

        Client::create([
            'name' => $this->name,
            'business_name' => $this->business_name,
            'tax_id' => $this->tax_id,
            'address' => $this->address,
            'city' => $this->city,
            'phone' => $this->phone,
            'email' => $this->email,
            'notes' => $this->notes,
        ]);

        session()->flash('success', 'Cliente creado correctamente');
        return redirect()->route('clients.index');
    }

    public function render()
    {
        return view('livewire.clients.create');
    }
}
