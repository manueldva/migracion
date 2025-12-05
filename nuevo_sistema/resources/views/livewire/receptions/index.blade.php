<div>
    <x-slot name="header">
        Recepciones
    </x-slot>

    <x-slot name="breadcrumb">
        <li class="breadcrumb-item active">Recepciones</li>
    </x-slot>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Listado de Recepciones</h3>

                    <div class="card-tools d-flex align-items-center">
                        <div class="input-group input-group-sm mr-2" style="width: 200px;">
                            <input wire:model.live.debounce.300ms="search" type="text" class="form-control float-right" placeholder="Buscar...">
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-default">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                        <a href="{{ route('receptions.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Nueva Recepción
                        </a>
                    </div>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap">
                        <thead>
                            <tr>
                                <th>Orden #</th>
                                <th>Fecha</th>
                                <th>Cliente</th>
                                <th>Equipo</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($receptions as $reception)
                                <tr>
                                    <td>{{ $reception->reception_number }}</td>
                                    <td>{{ $reception->created_at->format('d/m/Y H:i') }}</td>
                                    <td>{{ $reception->client->name }}</td>
                                    <td>
                                        {{ $reception->equipmentType->name }}<br>
                                        <small class="text-muted">{{ $reception->brand }} {{ $reception->model }}</small>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $reception->status->color() }}">
                                            {{ $reception->status->label() }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('receptions.show', $reception) }}" class="btn btn-sm btn-info" title="Ver">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('receptions.edit', $reception) }}" class="btn btn-sm btn-warning" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No hay recepciones registradas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer clearfix">
                    {{ $receptions->links() }}
                </div>
            </div>
        </div>
    </section>
</div>
