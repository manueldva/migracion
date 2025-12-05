<?php

namespace App\Livewire\Receptions;

use App\Models\Reception;
use Livewire\Component;
use Livewire\Attributes\Title;

#[Title('Detalles de Recepción')]
class Show extends Component
{
    public Reception $reception;

    public function mount(Reception $reception)
    {
        $this->reception = $reception;
    }

    public function render()
    {
        return view('livewire.receptions.show');
    }
}
