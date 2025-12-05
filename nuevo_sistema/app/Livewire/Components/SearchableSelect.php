<?php

namespace App\Livewire\Components;

use Livewire\Component;
use Livewire\Attributes\Modelable;

class SearchableSelect extends Component
{
    #[Modelable]
    public $selected = null;

    public $model; // Model class name (e.g., 'App\Models\Client')
    public $searchColumns = ['name']; // Columns to search
    public $displayColumn = 'name'; // Column to display in list
    public $label = '';
    public $placeholder = 'Buscar...';
    public $required = false;
    
    public $search = '';
    public $results = [];
    public $isOpen = false;
    public $selectedName = '';

    public function mount()
    {
        $this->loadSelectedName();
    }

    public function updatedSelected()
    {
        $this->loadSelectedName();
    }

    public function loadSelectedName()
    {
        if ($this->selected) {
            $record = $this->model::find($this->selected);
            if ($record) {
                $this->selectedName = $record->{$this->displayColumn};
            }
        } else {
            $this->selectedName = '';
        }
    }

    public $filters = []; // Array of filters ['column' => value]
    public $allowCreate = false; // Allow creating new records
    public $createLabel = 'Crear nuevo';
    public $onSearchChange = null; // Event to dispatch when search changes

    public function updatedSearch()
    {
        if ($this->onSearchChange) {
            $this->dispatch($this->onSearchChange, $this->search);
        }

        if (strlen($this->search) < 2) {
            $this->results = [];
            return;
        }

        $query = $this->model::query();

        // Apply filters
        foreach ($this->filters as $column => $value) {
            if (!is_null($value)) {
                $query->where($column, $value);
            }
        }

        $query->where(function($q) {
            foreach ($this->searchColumns as $column) {
                $q->orWhere($column, 'like', '%' . $this->search . '%');
            }
        });

        $this->results = $query->limit(10)->get();
        $this->isOpen = true;
    }

    public function createNew()
    {
        $this->dispatch('create-new-' . class_basename($this->model), search: $this->search);
        $this->isOpen = false;
    }

    public function select($id)
    {
        $this->selected = $id;
        $this->loadSelectedName();
        $this->search = '';
        $this->results = [];
        $this->isOpen = false;
    }

    public function clear()
    {
        $this->selected = null;
        $this->selectedName = '';
        $this->search = '';
    }

    public function render()
    {
        // Ensure selectedName is loaded if selected is set (handles parent updates)
        if ($this->selected && empty($this->selectedName)) {
            $this->loadSelectedName();
        }

        return view('livewire.components.searchable-select');
    }
}
