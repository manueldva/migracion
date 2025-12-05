<div>
    <x-slot name="header">
        Detalle de Recepción: {{ $reception->reception_number }}
    </x-slot>

    <x-slot name="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('receptions.index') }}">Recepciones</a></li>
        <li class="breadcrumb-item active">Detalle</li>
    </x-slot>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-9">
                    <div class="card card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title">Información del Equipo</h3>
                            <div class="card-tools">
                                <span class="badge badge-{{ $reception->status->color() }}">{{ $reception->status->label() }}</span>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <strong><i class="fas fa-user mr-1"></i> Cliente</strong>
                                    <p class="text-muted">
                                        {{ $reception->client->name }}
                                        @if($reception->client->business_name)
                                            <br><small>({{ $reception->client->business_name }})</small>
                                        @endif
                                        <br>
                                        <small>{{ $reception->client->email }} - {{ $reception->client->phone }}</small>
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <strong><i class="fas fa-desktop mr-1"></i> Equipo</strong>
                                    <p class="text-muted">
                                        {{ $reception->equipmentType->name }} - {{ $reception->brand }} {{ $reception->model }}
                                        <br>
                                        <small>S/N: {{ $reception->serial_number ?? 'N/A' }}</small>
                                    </p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-12">
                                    <strong><i class="fas fa-file-alt mr-1"></i> Motivo / Falla Reportada</strong>
                                    <p class="text-muted">{{ $reception->description }}</p>
                                    <p class="text-muted"><small>Motivo: {{ $reception->reason->name }}</small></p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-6">
                                    <strong><i class="fas fa-plug mr-1"></i> Accesorios</strong>
                                    <p class="text-muted">{{ $reception->accessories ?? 'Ninguno' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <strong><i class="fas fa-dollar-sign mr-1"></i> Costo Estimado</strong>
                                    <p class="text-muted">${{ number_format($reception->estimated_cost, 2) }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="text-muted text-sm">
                                Creado por: {{ $reception->user->name }} el {{ $reception->created_at->format('d/m/Y H:i') }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Acciones</h3>
                        </div>
                        <div class="card-body p-0">
                            <ul class="nav nav-pills flex-column">
                                {{-- <li class="nav-item">
                                    <a href="{{ route('receptions.edit', $reception) }}" class="nav-link">
                                        <i class="fas fa-edit text-warning mr-2"></i> Editar
                                    </a>
                                </li> --}}
                                <li class="nav-item">
                                    <a href="{{ route('receptions.print', $reception) }}" target="_blank" class="nav-link">
                                        <i class="fas fa-print text-secondary mr-2"></i> Imprimir Orden
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
