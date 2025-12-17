<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    public string $code = '';

    public function mount()
    {
        if (!Auth::check() || !session()->has('2fa_user_id')) {
            return redirect()->route('login');
        }

        if (!session()->has('verification_code')) {
            $verificationCode = rand(100000, 999999);
            session(['verification_code' => $verificationCode]);
            $user = Auth::user();
            Mail::raw("Tu código de verificación es: $verificationCode", function ($message) use ($user) {
                $message->to($user->email)
                        ->subject('Código de verificación');
            });
        }
    }

    public function verify()
    {
        $this->validate([
            'code' => 'required|string|size:6',
        ]);

        if ($this->code == session('verification_code')) {
            session()->forget('verification_code');
            session()->forget('2fa_user_id');
            return redirect()->route('dashboard');
        } else {
            $this->addError('code', 'El código de verificación es incorrecto.');
        }
    }

    public function resend()
    {
        $verificationCode = rand(100000, 999999);
        session(['verification_code' => $verificationCode]);
        $user = Auth::user();
        Mail::raw("Tu código de verificación es: $verificationCode", function ($message) use ($user) {
            $message->to($user->email)
                    ->subject('Código de verificación');
        });
        session()->flash('message', '¡Código reenviado a tu correo!');
    }
}; ?>

<div class="relative w-full max-w-md">
     <style>
            body {
                background: url('images/page-0007.jpg') no-repeat center center fixed;
                background-size: cover;
                font-family: sans-serif;
            }
        </style>
    <div class="absolute -top-14 left-1/2 transform -translate-x-1/2">
        <img src="images/logo2.png" alt="Verificación" class="w-24 h-24 rounded-full border-4 border-white shadow-md bg-white" />
    </div>

    <div class="bg-yellow-200 bg-opacity-90 p-8 pt-16 w-full shadow-lg"
         style="border-top-left-radius: 50px; border-top-right-radius: 30px; border-bottom-left-radius: 30px; border-bottom-right-radius: 30px;">
        
        <h1 class="text-2xl font-bold text-center text-black mb-2">VERIFICACIÓN DE CÓDIGO</h1>
        <p class="text-sm text-center mb-4 text-black">Ingresa el código que fue enviado a tu correo</p>
        @if (session()->has('message'))
            <div class="text-black text-center mb-2">{{ session('message') }}</div>
        @endif
        <form wire:submit.prevent="verify" class="flex flex-col gap-4 mt-4">
            <input type="text" wire:model="code" placeholder="Código de verificación" class="px-4 py-2 rounded-lg border border-gray-300 focus:outline-none text-sm text-black" required maxlength="6" />
            @error('code') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
            <button type="submit" class="w-full bg-black hover:bg-gray-900 text-white font-bold py-2 px-4 rounded-lg">VERIFICAR</button>
        </form>
        <div class="text-center text-sm text-black mt-4">
            ¿No recibiste el código?
            <a href="#" wire:click.prevent="resend" class="font-semibold text-black underline">Reenviar</a>
        </div>
    </div>
</div>