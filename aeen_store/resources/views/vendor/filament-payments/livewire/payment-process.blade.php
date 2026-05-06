<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white shadow-xl rounded-3xl overflow-hidden border border-slate-200 flex flex-col md:flex-row">
        
        <!-- Left Side: Payment Form -->
        <div class="w-full md:w-3/5 p-10 bg-white">
            <h2 class="text-3xl font-bold text-slate-800 mb-8 flex items-center gap-3">
                <x-heroicon-o-credit-card class="w-8 h-8 text-teal-600" />
                {{ trans('filament-payments::messages.view.choose_payment_method') }}
            </h2>
            
            <div class="w-full">
                <div class="grid grid-cols-1 gap-4 w-full">
                    @foreach ($gateways as $gateway)
                        <label for="gateway-{{ $gateway->id }}" class="w-full flex items-center p-5 bg-white border-2 border-slate-100 rounded-2xl cursor-pointer hover:border-teal-500 hover:bg-teal-50/20 transition-all group has-[:checked]:border-teal-600 has-[:checked]:bg-teal-50/40 has-[:checked]:shadow-md">
                            <div class="flex-shrink-0 flex items-center">
                                <input type="radio" 
                                       id="gateway-{{ $gateway->id }}" 
                                       name="gateway" 
                                       value="{{ $gateway->id }}" 
                                       wire:model.live="data.gateway"
                                       wire:change="calculateFee"
                                       class="w-6 h-6 text-teal-600 border-slate-300 focus:ring-teal-600 transition-all cursor-pointer" />
                            </div>
                            
                            <div class="ml-5 flex items-center justify-between flex-grow">
                                <div class="flex flex-col">
                                    <span class="text-lg font-bold text-slate-800 group-hover:text-teal-900 transition-colors">
                                        {{ $gateway->name }}
                                    </span>
                                    @if ($gateway->description)
                                        <span class="text-sm text-slate-500 font-medium group-hover:text-slate-600 transition-colors">
                                            {{ $gateway->description }}
                                        </span>
                                    @endif
                                </div>
                                
                                @if ($gateway->getFirstMediaUrl('image'))
                                    <img src="{{ $gateway->getFirstMediaUrl('image') }}" alt="{{ $gateway->name }}" class="h-10 w-auto object-contain grayscale group-hover:grayscale-0 transition-all opacity-80 group-hover:opacity-100" />
                                @endif
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>
            
            <div class="mt-10">
                <button wire:click="process" type="button" class="w-full bg-teal-600 hover:bg-teal-700 text-white font-bold py-4 px-8 rounded-2xl shadow-lg hover:shadow-xl transition-all flex items-center justify-center gap-3 text-lg cursor-pointer">
                    <x-heroicon-o-credit-card class="w-6 h-6" />
                    Proceed to Payment
                </button>
            </div>
            
            <p class="mt-8 text-xs text-slate-500 flex items-center gap-2">
                <x-heroicon-s-lock-closed class="w-4 h-4 text-slate-400" />
                Your transaction is secure and encrypted.
            </p>
        </div>

        <!-- Right Side: Order Summary -->
        <div class="w-full md:w-2/5 bg-slate-50/80 p-10 border-t md:border-t-0 md:border-l border-slate-200">
            <h2 class="text-2xl font-bold text-slate-800 mb-8">Order Summary</h2>
            
            <div class="flex items-center gap-4 mb-10 p-4 bg-white rounded-2xl border border-slate-200 shadow-sm">
                @if(method_exists($payment->model, 'hasMedia') && $payment->model->hasMedia('avatar'))
                    <img src="{{ $payment->model->getFirstMediaUrl('avatar') }}" alt="Logo" class="w-16 h-16 rounded-xl object-cover shadow-sm" />
                @else
                    <div class="w-16 h-16 rounded-xl bg-teal-100 flex items-center justify-center text-teal-600 shadow-sm">
                        <x-heroicon-o-cube class="w-8 h-8" />
                    </div>
                @endif
                <div>
                    <h3 class="text-lg font-bold text-slate-900">{{ $payment->model->name ?? 'Order Payment' }}</h3>
                    <p class="text-sm text-slate-500 font-medium">{{ $payment->detail }}</p>
                </div>
            </div>

            <div class="space-y-4">
                <div class="flex justify-between text-slate-600">
                    <span>Subtotal</span>
                    <span class="font-semibold text-slate-900">{{ Number::currency($payment->amount, $payment->method_currency) }}</span>
                </div>
                <div class="flex justify-between text-slate-600">
                    <span>Gateway Fee</span>
                    <span class="font-semibold text-slate-900">{{ Number::currency($payment->charge, $payment->method_currency) }}</span>
                </div>
                <div class="pt-6 border-t border-slate-200 flex justify-between items-center">
                    <span class="text-xl font-bold text-slate-900">Total</span>
                    <span class="text-3xl font-extrabold text-teal-600">
                        {{ Number::currency($payment->final_amount, $payment->method_currency) }}
                    </span>
                </div>
            </div>

            <div class="mt-12 text-sm text-slate-500 bg-teal-50/50 p-4 rounded-xl border border-teal-100">
                <p class="flex items-start gap-2 mb-2">
                    <x-heroicon-s-information-circle class="w-5 h-5 text-teal-500 mt-0.5" />
                    <span>{{ trans('filament-payments::messages.view.contact_us') }}</span>
                </p>
                @if(auth('web')->check())
                    <p class="mt-2 pt-2 border-t border-teal-100">Managing billing for: <span class="font-bold text-slate-700">{{ auth('web')->user()->name }}</span>.</p>
                @endif
            </div>
        </div>
        
    </div>
    <x-filament-actions::modals />
</div>

