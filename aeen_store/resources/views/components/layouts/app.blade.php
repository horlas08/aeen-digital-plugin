<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>{{ $title ?? 'Aeen Digital Store' }}</title>
        
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        
        <!-- Scripts / Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
        @filamentStyles
        <style>
            body { font-family: 'Outfit', sans-serif; }
            [x-cloak] { display: none !important; }
        </style>
    </head>
    <body class="bg-slate-50 text-slate-900 antialiased selection:bg-teal-500 selection:text-white">
        
        <header class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <div class="flex-shrink-0 flex items-center">
                        <a href="{{ route('store.index') }}" class="flex items-center gap-2">
                            <x-heroicon-s-sparkles class="w-8 h-8 text-teal-600" />
                            <span class="font-bold text-xl tracking-tight text-slate-800">Aeen Digital</span>
                        </a>
                    </div>
                    <nav class="hidden md:flex space-x-8">
                        <a href="{{ route('store.index') }}" class="text-slate-600 hover:text-teal-600 font-medium transition-colors">Catalog</a>
                        <a href="#" class="text-slate-600 hover:text-teal-600 font-medium transition-colors">Support</a>
                    </nav>
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('store.cart') }}" class="relative text-slate-600 hover:text-teal-600 transition-colors">
                            <x-heroicon-o-shopping-bag class="w-6 h-6" />
                            @livewire('storefront.cart-badge')
                        </a>
                        
                        @auth
                            <a href="{{ route('store.dashboard') }}" class="text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 px-4 py-2 rounded-full transition-colors">
                                My Dashboard
                            </a>
                            <form method="POST" action="{{ route('store.logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="text-sm font-medium text-white bg-slate-700 hover:bg-slate-900 px-4 py-2 rounded-full transition-colors shadow-sm cursor-pointer">
                                    Sign Out
                                </button>
                            </form>
                        @else
                            <a href="{{ route('store.register') }}" class="text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 px-4 py-2 rounded-full transition-colors">
                                Register
                            </a>
                            <a href="{{ route('store.login') }}" class="text-sm font-medium text-white bg-teal-600 hover:bg-teal-700 px-4 py-2 rounded-full transition-colors shadow-sm">
                                Sign In
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </header>

        <main>
            {{ $slot }}
        </main>

        <footer class="bg-slate-900 text-slate-400 py-12 mt-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="col-span-1 md:col-span-2">
                    <span class="font-bold text-xl text-white flex items-center gap-2 mb-4">
                        <x-heroicon-s-sparkles class="w-6 h-6 text-teal-500" />
                        Aeen Digital
                    </span>
                    <p class="max-w-xs text-sm">
                        Your premium destination for instant digital services, e-sims, and gift cards worldwide.
                    </p>
                </div>
                <div>
                    <h3 class="text-white font-semibold mb-4">Quick Links</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-teal-400 transition-colors">Store Catalog</a></li>
                        <li><a href="#" class="hover:text-teal-400 transition-colors">Check Balance</a></li>
                        <li><a href="#" class="hover:text-teal-400 transition-colors">Redeem Code</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-white font-semibold mb-4">Legal</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-teal-400 transition-colors">Terms of Service</a></li>
                        <li><a href="#" class="hover:text-teal-400 transition-colors">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-teal-400 transition-colors">Refund Policy</a></li>
                    </ul>
                </div>
            </div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12 pt-8 border-t border-slate-800 text-sm text-center">
                &copy; {{ date('Y') }} Aeen Digital Store. All rights reserved.
            </div>
        </footer>

        @livewire('notifications')
        @livewire('storefront.comparison-drawer')
        @livewireScripts
        @filamentScripts
        <!-- Alpine is injected by Livewire automatically -->
    </body>
</html>
