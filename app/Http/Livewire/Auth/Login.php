<?php

namespace App\Http\Livewire\Auth;

use Livewire\Component;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;

class Login extends Component
{
    public $email = '';
    public $password = '';
    public $remember = false;

    protected $rules = [
        'email' => 'required|email',
        'password' => 'required',
    ];

    public function mount() {
        // Optional: pre-fill for demo
        $this->fill([
            'email' => 'admin@gmail.com',
            'password' => '123456789'
        ]);
    }

    public function store()
    {
        $credentials = $this->validate();

        if (!Auth::attempt($credentials, $this->remember)) {
            throw ValidationException::withMessages([
                'email' => 'Your credentials could not be verified.'
            ]);
        }

        session()->regenerate();

        return redirect()->intended('/dashboard');
    }

    public function render()
    {
        // Use app layout
        return view('livewire.auth.login')->layout('layouts.app');
    }
}
