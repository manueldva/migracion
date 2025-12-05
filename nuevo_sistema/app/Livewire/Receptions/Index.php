<?php

namespace App\Livewire\Receptions;

use App\Models\Reception;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;

#[Title('Recepciones')]
class Index extends Component
{
    use WithPagination;

    public $search = '';

    public function render()
    {
        $receptions = Reception::with(['client', 'equipmentType'])
            ->where(function ($query) {
                $query->where('reception_number', 'like', '%' . $this->search . '%')
                    ->orWhereHas('client', function ($q) {
                        $q->where('name', 'like', '%' . $this->search . '%')
                          ->orWhere('business_name', 'like', '%' . $this->search . '%');
                    })
                    ->orWhere('brand', 'like', '%' . $this->search . '%')
                    ->orWhere('model', 'like', '%' . $this->search . '%')
                    ->orWhere('serial_number', 'like', '%' . $this->search . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.receptions.index', [
            'receptions' => $receptions
        ]);
    }
}
