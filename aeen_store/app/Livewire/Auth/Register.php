<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class Register extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    protected $rules = [
        'name'     => 'required|string|max:255',
        'email'    => 'required|email|unique:users,email',
        'password' => 'required|string|min:8|confirmed',
    ];

    public function register()
    {
        $this->validate();

        $referrer = null;
        if ($refCode = request()->cookie('referral_code')) {
            $referrer = User::where('referral_code', $refCode)->first();
        }

        $user = User::create([
            'name'        => $this->name,
            'email'       => $this->email,
            'password'    => Hash::make($this->password),
            'referred_by' => $referrer?->id,
        ]);

        Auth::login($user);
        session()->regenerate();

        return redirect()->route('store.index');
    }

    public function render()
    {
        return view('livewire.auth.register')
            ->layout('components.layouts.app', ['title' => 'Create Account - Aeen Store']);
    }
}
