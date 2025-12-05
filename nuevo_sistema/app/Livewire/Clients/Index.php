<?php

namespace App\Livewire\Clients;

use App\Models\Client;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
class Index extends Component
{
    use WithPagination;

    public $search = '';

    public function render()
    {
        $clients = Client::query()
            ->where('name', 'like', '%' . $this->search . '%')
            ->orWhere('business_name', 'like', '%' . $this->search . '%')
            ->orWhere('tax_id', 'like', '%' . $this->search . '%')
            ->orderBy('name')
            ->paginate(10);

        return view('livewire.clients.index', [
            'clients' => $clients,
        ]);
    }

    public function delete($id)
    {
        $client = Client::findOrFail($id);
        $client->delete();
        
        $this->dispatch('client-deleted');
    }
}
