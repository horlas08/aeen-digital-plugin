<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3 mb-6">
        @foreach($providerBalances as $driver => $data)
            <x-filament::section>
                <x-slot name="heading">
                    Provider: {{ ucfirst($driver) }}
                </x-slot>
                
                <div class="flex flex-col gap-2">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Status:</span>
                        <span class="font-bold {{ $data['status'] === 'OK' ? 'text-success-600' : 'text-danger-600' }}">
                            {{ $data['status'] }}
                        </span>
                    </div>
                    @if($data['status'] === 'OK')
                        <div class="flex justify-between">
                            <span class="text-gray-500">Balance:</span>
                            <span class="font-bold text-xl">
                                {{ number_format((float)$data['balance'], 2) }} {{ $data['currency'] }}
                            </span>
                        </div>
                    @endif
                </div>
            </x-filament::section>
        @endforeach
    </div>

    <x-filament::section>
        <x-slot name="heading">
            Catalog Management
        </x-slot>

        <p class="mb-4">
            Syncing the catalog will fetch products from all healthy digital service providers, merge duplicate products, 
            and update the ecommerce product table.
        </p>

        <x-filament::button wire:click="syncCatalog" icon="heroicon-m-arrow-path">
            Sync Catalog Now
        </x-filament::button>
    </x-filament::section>
</x-filament-panels::page>
