<div class="min-h-screen flex items-center justify-center bg-slate-50 py-12 px-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <a href="{{ route('store.index') }}" class="inline-flex items-center gap-2 text-teal-600 font-bold text-2xl">
                <x-heroicon-s-sparkles class="w-8 h-8" />
                Aeen Digital
            </a>
            <h1 class="mt-4 text-3xl font-extrabold text-slate-900">Create your account</h1>
            <p class="mt-2 text-slate-500">Join thousands of customers buying digital products</p>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-8">
            <form wire:submit="register" class="space-y-5">
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700 mb-1.5">Full Name</label>
                    <input wire:model="name" type="text" id="name" autocomplete="name"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-shadow text-slate-900 placeholder-slate-400"
                        placeholder="John Doe">
                    @error('name') <p class="mt-1.5 text-sm text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">Email address</label>
                    <input wire:model="email" type="email" id="email" autocomplete="email"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-shadow text-slate-900 placeholder-slate-400"
                        placeholder="you@example.com">
                    @error('email') <p class="mt-1.5 text-sm text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">Password</label>
                    <input wire:model="password" type="password" id="password" autocomplete="new-password"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-shadow text-slate-900"
                        placeholder="Minimum 8 characters">
                    @error('password') <p class="mt-1.5 text-sm text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1.5">Confirm Password</label>
                    <input wire:model="password_confirmation" type="password" id="password_confirmation"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-shadow text-slate-900"
                        placeholder="Re-enter your password">
                </div>

                <button type="submit"
                    class="w-full flex justify-center py-3.5 px-4 rounded-xl text-base font-bold text-white bg-teal-600 hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 transition-all transform active:scale-[0.98] shadow-sm mt-2">
                    <span wire:loading.remove>Create Account</span>
                    <span wire:loading class="flex items-center gap-2">
                        <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        Creating...
                    </span>
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-500">
                Already have an account?
                <a href="{{ route('store.login') }}" class="font-semibold text-teal-600 hover:text-teal-700 transition-colors">Sign in</a>
            </p>
        </div>
    </div>
</div>
