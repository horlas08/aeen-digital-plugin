<x-filament-panels::page>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($services as $service)
            <x-filament::section>
                <x-slot name="heading">
                    <div class="flex items-center justify-between w-full">
                        <span class="capitalize text-lg font-bold">{{ $service['name'] }}</span>
                        
                        <x-filament::badge :color="$service['is_active'] ? 'success' : 'danger'">
                            {{ $service['is_active'] ? 'Active' : 'Disabled' }}
                        </x-filament::badge>
                    </div>
                </x-slot>

                <div class="py-4 space-y-4">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Products Synced:</span>
                        <span class="font-medium">{{ $service['stats']['products'] }}</span>
                    </div>
                    
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Capabilities:</span>
                        <div class="flex flex-wrap gap-1 justify-end">
                            @foreach($service['capabilities'] as $cap)
                                <x-filament::badge color="info" size="sm">
                                    {{ $cap }}
                                </x-filament::badge>
                            @endforeach
                            @if(empty($service['capabilities']))
                                <span class="text-gray-400 italic">None</span>
                            @endif
                        </div>
                    </div>
                </div>

                <x-slot name="footerActions">
                    <x-filament::button 
                        wire:click="toggleService('{{ $service['name'] }}')"
                        :color="$service['is_active'] ? 'danger' : 'success'"
                        size="sm"
                    >
                        {{ $service['is_active'] ? 'Disable' : 'Enable' }}
                    </x-filament::button>

                    <x-filament::button
                        wire:click="syncDriver('{{ $service['name'] }}')"
                        wire:loading.attr="disabled"
                        wire:target="syncDriver('{{ $service['name'] }}')"
                        color="info"
                        size="sm"
                        icon="heroicon-o-arrow-path"
                    >
                        <span wire:loading.remove wire:target="syncDriver('{{ $service['name'] }}')">Sync</span>
                        <span wire:loading wire:target="syncDriver('{{ $service['name'] }}')">Syncing…</span>
                    </x-filament::button>

                    @if(in_array('balance', $service['capabilities']))
                        <x-filament::button 
                            wire:click="checkBalance('{{ $service['name'] }}')"
                            color="gray"
                            size="sm"
                            icon="heroicon-o-currency-dollar"
                        >
                            Check Balance
                        </x-filament::button>
                    @endif
                </x-slot>
            </x-filament::section>
        @endforeach
    </div>
</x-filament-panels::page>
