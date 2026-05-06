@php
    $id = $getId();
    $isDisabled = $isDisabled();
    $statePath = $getStatePath();
@endphp

<div class="grid grid-cols-1 gap-4 w-full">
    @foreach ($getOptions() as $value => $label)
        <label for="{{ $id . '-' . $value }}" class="w-full flex items-center p-5 bg-white border-2 border-slate-100 rounded-2xl cursor-pointer hover:border-teal-500 hover:bg-teal-50/20 transition-all group has-[:checked]:border-teal-600 has-[:checked]:bg-teal-50/40 has-[:checked]:shadow-md">
            <div class="flex-shrink-0 flex items-center">
                <x-filament::input.radio
                    :valid="! $errors->has($statePath)"
                    :attributes="
                        \Filament\Support\prepare_inherited_attributes($getExtraInputAttributeBag())
                            ->merge([
                                'disabled' => $isDisabled || $isOptionDisabled($value, $label),
                                'id' => $id . '-' . $value,
                                'name' => $id,
                                'value' => $value,
                                'wire:loading.attr' => 'disabled',
                                $applyStateBindingModifiers('wire:model') => $statePath,
                            ], escape: false)
                            ->class(['w-6 h-6 text-teal-600 border-slate-300 focus:ring-teal-600 transition-all'])
                    "
                />
            </div>
            
            <div class="ml-5 flex items-center justify-between flex-grow">
                <div class="flex flex-col">
                    <span class="text-lg font-bold text-slate-800 group-hover:text-teal-900 transition-colors">
                        {{ $label }}
                    </span>
                    @if ($hasDescription($value))
                        <span class="text-sm text-slate-500 font-medium group-hover:text-slate-600 transition-colors">
                            {{ $getDescription($value) }}
                        </span>
                    @endif
                </div>
                
                @php $gateway = \TomatoPHP\FilamentPayments\Models\PaymentGateway::query()->find($value); @endphp
                @if ($gateway && $gateway->getFirstMediaUrl('image'))
                    <img src="{{ $gateway->getFirstMediaUrl('image') }}" alt="{{ $gateway->name }}" class="h-10 w-auto object-contain grayscale group-hover:grayscale-0 transition-all opacity-80 group-hover:opacity-100" />
                @endif
            </div>
        </label>
    @endforeach
</div>

