<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Logout extends Component
{
    public function logout()
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();

        return redirect()->route('login');
    }

    public function render()
    {
        return <<<'HTML'
            <a href="#" wire:click.prevent="logout" class="dropdown-item">
                <i class="fas fa-sign-out-alt mr-2"></i> Cerrar Sesión
            </a>
        HTML;
    }
}
