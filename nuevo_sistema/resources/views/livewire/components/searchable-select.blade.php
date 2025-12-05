<div class="form-group" x-data="{ open: @entangle('isOpen') }">
    @if($label)
        <label>{{ $label }} @if($required) <span class="text-danger">*</span> @endif</label>
    @endif
    
    <div class="position-relative">
        @if($selected)
            <div class="input-group">
                <input type="text" class="form-control" value="{{ $selectedName }}" readonly>
                <div class="input-group-append">
                    <button class="btn btn-outline-secondary" type="button" wire:click="clear">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            <!-- Hidden input for form submission if needed, though Livewire handles the binding -->
        @else
            <div class="input-group">
                <input 
                    type="text" 
                    class="form-control" 
                    placeholder="{{ $placeholder }}" 
                    wire:model.live.debounce.300ms="search"
                    @focus="open = true"
                    @click.outside="open = false"
                >
                @if($allowCreate)
                    <div class="input-group-append">
                        <button class="btn btn-outline-primary" type="button" wire:click="createNew" title="{{ $createLabel }}">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                @endif
            </div>
            
            @if(count($results) > 0 && $isOpen)
                <div class="position-absolute w-100 bg-white border rounded shadow-sm mt-1" style="z-index: 1000; max-height: 200px; overflow-y: auto;">
                    <ul class="list-group list-group-flush">
                        @foreach($results as $result)
                            <li 
                                class="list-group-item list-group-item-action cursor-pointer" 
                                style="cursor: pointer;"
                                wire:click="select({{ $result->id }})"
                            >
                                {{ $result->{$displayColumn} }}
                                @if(isset($result->business_name))
                                    <small class="text-muted">({{ $result->business_name }})</small>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            @elseif(strlen($search) >= 2 && count($results) === 0 && $isOpen)
                <div class="position-absolute w-100 bg-white border rounded shadow-sm mt-1 p-2 text-center text-muted" style="z-index: 1000;">
                    No se encontraron resultados.
                    @if($allowCreate)
                        <div class="mt-2">
                            <button type="button" class="btn btn-sm btn-outline-primary" wire:click="createNew">
                                <i class="fas fa-plus"></i> {{ $createLabel }}
                            </button>
                        </div>
                    @endif
                </div>
            @endif
        @endif
    </div>
</div>
