<div>
    <x-slot name="header">
        Editar Recepción: {{ $reception->reception_number }}
    </x-slot>

    <x-slot name="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('receptions.index') }}">Recepciones</a></li>
        <li class="breadcrumb-item active">Editar</li>
    </x-slot>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Datos de la Recepción</h3>
                </div>
                <form wire:submit="update">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <livewire:components.searchable-select 
                                        model="App\Models\Client" 
                                        :searchColumns="['name', 'business_name', 'tax_id']" 
                                        displayColumn="name" 
                                        label="Cliente"
                                        placeholder="Buscar cliente..."
                                        :required="true"
                                        wire:model.live="client_id"
                                    />
                                    @error('client_id') <span class="error invalid-feedback d-block">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <livewire:components.searchable-select 
                                        model="App\Models\EquipmentType" 
                                        :searchColumns="['name']" 
                                        displayColumn="name" 
                                        label="Tipo de Equipo"
                                        placeholder="Buscar tipo..."
                                        :required="true"
                                        wire:model.live="equipment_type_id"
                                        :allow-create="true"
                                        create-label="Crear nuevo tipo"
                                        on-search-change="update-equipment-type-search"
                                    />
                                    @error('equipment_type_id') <span class="error invalid-feedback d-block">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <livewire:components.searchable-select 
                                        model="App\Models\Reason" 
                                        :searchColumns="['name']" 
                                        displayColumn="name" 
                                        label="Motivo de Ingreso"
                                        placeholder="Buscar motivo..."
                                        :required="true"
                                        wire:model.live="reason_id"
                                        :allow-create="true"
                                        create-label="Crear nuevo motivo"
                                        on-search-change="update-reason-search"
                                    />
                                    @error('reason_id') <span class="error invalid-feedback d-block">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <livewire:components.searchable-select 
                                        model="App\Models\Brand" 
                                        :searchColumns="['name']" 
                                        displayColumn="name" 
                                        label="Marca"
                                        placeholder="Buscar marca..."
                                        :required="true"
                                        wire:model.live="brand_id"
                                        :allow-create="true"
                                        create-label="Crear nueva marca"
                                        on-search-change="update-brand-search"
                                    />
                                    @error('brand_id') <span class="error invalid-feedback d-block">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <livewire:components.searchable-select 
                                        model="App\Models\DeviceModel" 
                                        :searchColumns="['name']" 
                                        displayColumn="name" 
                                        label="Modelo"
                                        placeholder="Buscar modelo..."
                                        :required="true"
                                        wire:model.live="device_model_id"
                                        :filters="['brand_id' => $brand_id]"
                                        :allow-create="true"
                                        create-label="Crear nuevo modelo"
                                        on-search-change="update-device-model-search"
                                    />
                                    @error('device_model_id') <span class="error invalid-feedback d-block">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="serial_number">Número de Serie</label>
                                    <input wire:model="serial_number" type="text" class="form-control @error('serial_number') is-invalid @enderror" id="serial_number" placeholder="Opcional">
                                    @error('serial_number') <span class="error invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="description">Descripción de la Falla / Motivo <span class="text-danger">*</span></label>
                            <textarea wire:model="description" class="form-control @error('description') is-invalid @enderror" id="description" rows="3" placeholder="Describa el problema reportado por el cliente"></textarea>
                            @error('description') <span class="error invalid-feedback">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group">
                            <label for="accessories">Accesorios</label>
                            <input wire:model="accessories" type="text" class="form-control @error('accessories') is-invalid @enderror" id="accessories" placeholder="Ej: Cargador, Funda, Mouse">
                            @error('accessories') <span class="error invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="form-group">
                             <label for="estimated_cost">Costo Estimado</label>
                             <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">$</span>
                                </div>
                                <input wire:model="estimated_cost" type="number" step="0.01" class="form-control @error('estimated_cost') is-invalid @enderror" id="estimated_cost" placeholder="0.00">
                             </div>
                             @error('estimated_cost') <span class="error invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="text-muted text-sm mb-3">
                            <span class="text-danger">*</span> Campos obligatorios
                        </div>

                    </div>
                    <div class="card-footer d-flex justify-content-end">
                        <a href="{{ route('receptions.index') }}" class="btn btn-default mr-2">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Actualizar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
