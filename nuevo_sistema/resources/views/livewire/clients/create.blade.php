<div>
    <x-slot name="header">
        Nuevo Cliente
    </x-slot>

    <x-slot name="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('clients.index') }}">Clientes</a></li>
        <li class="breadcrumb-item active">Nuevo</li>
    </x-slot>

    <div class="row">
        <div class="col-md-12">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Información del Cliente</h3>
                </div>
                <!-- /.card-header -->
                <!-- form start -->
                <form wire:submit="save">
                    <div class="card-body">
                        <p class="text-sm text-muted mb-3">Los campos marcados con <span class="text-danger">*</span> son obligatorios.</p>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">Nombre Completo <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" wire:model="name" placeholder="Ingrese nombre">
                                    @error('name') <span class="error invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="business_name">Razón Social</label>
                                    <input type="text" class="form-control @error('business_name') is-invalid @enderror" id="business_name" wire:model="business_name" placeholder="Ingrese razón social">
                                    @error('business_name') <span class="error invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tax_id">CUIT/DNI</label>
                                    <input type="text" class="form-control @error('tax_id') is-invalid @enderror" id="tax_id" wire:model="tax_id" placeholder="Ingrese CUIT o DNI">
                                    @error('tax_id') <span class="error invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" wire:model="email" placeholder="Ingrese email">
                                    @error('email') <span class="error invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone">Teléfono</label>
                                    <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" wire:model="phone" placeholder="Ingrese teléfono">
                                    @error('phone') <span class="error invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="city">Ciudad</label>
                                    <input type="text" class="form-control @error('city') is-invalid @enderror" id="city" wire:model="city" placeholder="Ingrese ciudad">
                                    @error('city') <span class="error invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="address">Dirección</label>
                            <input type="text" class="form-control @error('address') is-invalid @enderror" id="address" wire:model="address" placeholder="Ingrese dirección">
                            @error('address') <span class="error invalid-feedback">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group">
                            <label for="notes">Notas</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" wire:model="notes" rows="3" placeholder="Notas adicionales..."></textarea>
                            @error('notes') <span class="error invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <!-- /.card-body -->

                    <div class="card-footer d-flex justify-content-end">
                        <a href="{{ route('clients.index') }}" class="btn btn-default mr-2">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Guardar
                        </button>
                    </div>
                </form>
            </div>
            <!-- /.card -->
        </div>
    </div>
</div>
