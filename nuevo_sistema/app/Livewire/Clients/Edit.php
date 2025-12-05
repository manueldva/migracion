<?php

namespace App\Livewire\Clients;

use App\Models\Client;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Rule;
use Livewire\Component;

#[Layout('components.layouts.app')]
class Edit extends Component
{
    public Client $client;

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

    public function mount(Client $client)
    {
        $this->client = $client;
        $this->name = $client->name;
        $this->business_name = $client->business_name;
        $this->tax_id = $client->tax_id;
        $this->address = $client->address;
        $this->city = $client->city;
        $this->phone = $client->phone;
        $this->email = $client->email;
        $this->notes = $client->notes;
    }

    public function save()
    {
        $this->validate();

        $this->client->update([
            'name' => $this->name,
            'business_name' => $this->business_name,
            'tax_id' => $this->tax_id,
            'address' => $this->address,
            'city' => $this->city,
            'phone' => $this->phone,
            'email' => $this->email,
            'notes' => $this->notes,
        ]);

        session()->flash('success', 'Cliente actualizado correctamente');
        return redirect()->route('clients.index');
    }

    public function render()
    {
        return view('livewire.clients.edit');
    }
}
