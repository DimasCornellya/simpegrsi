
<x-filament-panels::page>
    <x-filament-panels::form wire:submit="save">
        {{ $this->form }}

        <div class="flex justify-end gap-x-4">
            <x-filament::button
                type="button"
                color="gray"
                wire:click="cancel"
            >
                Kembali
            </x-filament::button>
        </div>
    </x-filament-panels::form>
</x-filament-panels::page>