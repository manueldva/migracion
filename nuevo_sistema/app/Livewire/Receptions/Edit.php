<?php

namespace App\Livewire\Receptions;

use App\Models\Reception;
use Livewire\Component;
use Livewire\Attributes\Title;
use Livewire\Attributes\On;

#[Title('Editar Recepción')]
class Edit extends Component
{
    public Reception $reception;

    public $client_id;
    public $equipment_type_id;
    public $reason_id;
    public $brand_id;
    public $device_model_id;
    public $serial_number;
    public $accessories;
    public $description;
    public $estimated_cost;

    // Search terms for create-on-save
    public $equipment_type_search = '';
    public $reason_search = '';
    public $brand_search = '';
    public $device_model_search = '';

    #[On('update-equipment-type-search')]
    public function updateEquipmentTypeSearch($val) { $this->equipment_type_search = $val; }

    #[On('update-reason-search')]
    public function updateReasonSearch($val) { $this->reason_search = $val; }

    #[On('update-brand-search')]
    public function updateBrandSearch($val) { $this->brand_search = $val; }

    #[On('update-device-model-search')]
    public function updateDeviceModelSearch($val) { $this->device_model_search = $val; }

    public function mount(Reception $reception)
    {
        $this->reception = $reception;
        $this->client_id = $reception->client_id;
        $this->equipment_type_id = $reception->equipment_type_id;
        $this->reason_id = $reception->reason_id;
        $this->brand_id = $reception->brand_id;
        $this->device_model_id = $reception->device_model_id;
        $this->serial_number = $reception->serial_number;
        $this->accessories = $reception->accessories;
        $this->description = $reception->description;
        $this->estimated_cost = $reception->estimated_cost;
    }

    public function update()
    {
        // Handle auto-creation before validation
        $tenantId = auth()->user()->tenant_id ?? \App\Models\Tenant::first()->id;

        if (!$this->equipment_type_id && $this->equipment_type_search) {
            $type = \App\Models\EquipmentType::firstOrCreate(
                ['name' => $this->equipment_type_search, 'tenant_id' => $tenantId]
            );
            $this->equipment_type_id = $type->id;
        }

        if (!$this->reason_id && $this->reason_search) {
            $reason = \App\Models\Reason::firstOrCreate(
                ['name' => $this->reason_search, 'tenant_id' => $tenantId]
            );
            $this->reason_id = $reason->id;
        }

        if (!$this->brand_id && $this->brand_search) {
            $brand = \App\Models\Brand::firstOrCreate(
                ['name' => $this->brand_search, 'tenant_id' => $tenantId]
            );
            $this->brand_id = $brand->id;
        }

        if (!$this->device_model_id && $this->device_model_search && $this->brand_id) {
            $model = \App\Models\DeviceModel::firstOrCreate(
                ['name' => $this->device_model_search, 'brand_id' => $this->brand_id, 'tenant_id' => $tenantId]
            );
            $this->device_model_id = $model->id;
        }

        $this->validate([
            'client_id' => 'required|exists:clients,id',
            'equipment_type_id' => 'required|exists:equipment_types,id',
            'reason_id' => 'required|exists:reasons,id',
            'brand_id' => 'required|exists:brands,id',
            'device_model_id' => 'required|exists:device_models,id',
            'serial_number' => 'nullable|string|max:255',
            'description' => 'required|string',
            'accessories' => 'nullable|string',
            'estimated_cost' => 'nullable|numeric|min:0',
        ]);

        // Get Brand and Model names for backward compatibility
        $brand = \App\Models\Brand::find($this->brand_id);
        $model = \App\Models\DeviceModel::find($this->device_model_id);

        $this->reception->update([
            'client_id' => $this->client_id,
            'equipment_type_id' => $this->equipment_type_id,
            'reason_id' => $this->reason_id,
            'brand_id' => $this->brand_id,
            'device_model_id' => $this->device_model_id,
            'brand' => $brand ? $brand->name : null,
            'model' => $model ? $model->name : null,
            'serial_number' => $this->serial_number,
            'description' => $this->description,
            'accessories' => $this->accessories,
            'estimated_cost' => $this->estimated_cost,
        ]);

        session()->flash('success', 'Recepción actualizada correctamente');
        return redirect()->route('receptions.index');
    }

    #[On('create-new-Brand')]
    public function createNewBrand($search)
    {
        $this->js("
            Swal.fire({
                title: 'Nueva Marca',
                input: 'text',
                inputValue: '$search',
                inputLabel: 'Nombre de la marca',
                showCancelButton: true,
                confirmButtonText: 'Guardar',
                cancelButtonText: 'Cancelar',
                inputValidator: (value) => {
                    if (!value) {
                        return 'El nombre es obligatorio'
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    \$wire.saveNewBrand(result.value);
                }
            })
        ");
    }

    public function saveNewBrand($name)
    {
        $brand = \App\Models\Brand::create([
            'name' => $name,
            'tenant_id' => auth()->user()->tenant_id ?? \App\Models\Tenant::first()->id,
        ]);

        $this->brand_id = $brand->id;
        $this->js("const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000
        }); Toast.fire({ icon: 'success', title: 'Marca creada correctamente' })");
    }

    #[On('create-new-DeviceModel')]
    public function createNewDeviceModel($search)
    {
        if (!$this->brand_id) {
            $this->js("Swal.fire('Error', 'Debe seleccionar una marca primero', 'error')");
            return;
        }

        $this->js("
            Swal.fire({
                title: 'Nuevo Modelo',
                input: 'text',
                inputValue: '$search',
                inputLabel: 'Nombre del modelo',
                showCancelButton: true,
                confirmButtonText: 'Guardar',
                cancelButtonText: 'Cancelar',
                inputValidator: (value) => {
                    if (!value) {
                        return 'El nombre es obligatorio'
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    \$wire.saveNewDeviceModel(result.value);
                }
            })
        ");
    }

    public function saveNewDeviceModel($name)
    {
        $model = \App\Models\DeviceModel::create([
            'name' => $name,
            'brand_id' => $this->brand_id,
            'tenant_id' => auth()->user()->tenant_id ?? \App\Models\Tenant::first()->id,
        ]);

        $this->device_model_id = $model->id;
        $this->js("const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000
        }); Toast.fire({ icon: 'success', title: 'Modelo creado correctamente' })");
    }

    #[On('create-new-EquipmentType')]
    public function createNewEquipmentType($search)
    {
        $this->js("
            Swal.fire({
                title: 'Nuevo Tipo de Equipo',
                input: 'text',
                inputValue: '$search',
                inputLabel: 'Nombre del tipo',
                showCancelButton: true,
                confirmButtonText: 'Guardar',
                cancelButtonText: 'Cancelar',
                inputValidator: (value) => {
                    if (!value) {
                        return 'El nombre es obligatorio'
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    \$wire.saveNewEquipmentType(result.value);
                }
            })
        ");
    }

    public function saveNewEquipmentType($name)
    {
        $type = \App\Models\EquipmentType::create([
            'name' => $name,
            'tenant_id' => auth()->user()->tenant_id ?? \App\Models\Tenant::first()->id,
        ]);

        $this->equipment_type_id = $type->id;
        $this->js("const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000
        }); Toast.fire({ icon: 'success', title: 'Tipo de equipo creado correctamente' })");
    }

    #[On('create-new-Reason')]
    public function createNewReason($search)
    {
        $this->js("
            Swal.fire({
                title: 'Nuevo Motivo de Ingreso',
                input: 'text',
                inputValue: '$search',
                inputLabel: 'Nombre del motivo',
                showCancelButton: true,
                confirmButtonText: 'Guardar',
                cancelButtonText: 'Cancelar',
                inputValidator: (value) => {
                    if (!value) {
                        return 'El nombre es obligatorio'
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    \$wire.saveNewReason(result.value);
                }
            })
        ");
    }

    public function saveNewReason($name)
    {
        $reason = \App\Models\Reason::create([
            'name' => $name,
            'tenant_id' => auth()->user()->tenant_id ?? \App\Models\Tenant::first()->id,
        ]);

        $this->reason_id = $reason->id;
        $this->js("const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000
        }); Toast.fire({ icon: 'success', title: 'Motivo creado correctamente' })");
    }

    public function render()
    {
        return view('livewire.receptions.edit');
    }
}
