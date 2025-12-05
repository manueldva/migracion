<script>
    document.addEventListener('livewire:initialized', () => {
        @if (session('success'))
            Toast.fire({
                icon: 'success',
                title: "{{ session('success') }}"
            });
        @endif

        @if (session('error'))
            Toast.fire({
                icon: 'error',
                title: "{{ session('error') }}"
            });
        @endif

        Livewire.on('saved', (message) => {
            Toast.fire({
                icon: 'success',
                title: typeof message === 'string' ? message : 'Operación realizada con éxito'
            });
        });

        Livewire.on('client-deleted', () => {
            Toast.fire({
                icon: 'success',
                title: 'Cliente eliminado correctamente'
            });
        });
        
        Livewire.on('error', (message) => {
            Toast.fire({
                icon: 'error',
                title: typeof message === 'string' ? message : 'Ocurrió un error'
            });
        });
    });
</script>
