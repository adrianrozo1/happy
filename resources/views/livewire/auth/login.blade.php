<?php

use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    #[Validate('required|string|email')]
    public string $email = '';

    #[Validate('required|string')]
    public string $password = '';

    public bool $remember = false;

    public function login(): void
    {
        $this->validate();

        $this->ensureIsNotRateLimited();

        if (! Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            RateLimiter::hit($this->throttleKey());
            throw ValidationException::withMessages(['email' => __('auth.failed')]);
        }

        RateLimiter::clear($this->throttleKey());
        Session::regenerate();

        Session::put('2fa_user_id', Auth::id());
        $this->redirect(route('verify.code'), navigate: true);
    }

    protected function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) return;

        event(new Lockout(request()));
        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => __('auth.throttle', ['seconds' => $seconds, 'minutes' => ceil($seconds / 60)])
        ]);
    }

    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->email).'|'.request()->ip());
    }
}; ?>


<div class="min-h-screen bg-cover bg-center flex flex-col items-center justify-center">    
        <style>
            body {
                background: url('images/page-0013.jpg') no-repeat center center fixed;
                background-size: cover;
                font-family: sans-serif;
            }
        </style>
        
    <!-- Logo superior -->
    <div class="bg-yellow-500 p-8 rounded-lg shadow-lg w-full max-w-md">
        <div class="flex justify-center mb-4">
            <img src="images/logo2.png" alt="Happy Logo" class="h-16">
            
        </div>
        <h1 class="text-4xl font-bold text-black text-center mb-2">
            <span class="resize-none font-bold" style="font-size: 2.5rem;">PERFIL</span>
        </h1>
        <p class="text-justify text-black mb-4">
            <span class="text-black font-bold text-lg">Inicia sesión con su cuenta.</span>
            <span class="text-black">Ingresa tu correo electrónico y contraseña a continuación para iniciar sesión.</span>
        </p>
    

        <!-- Formulario -->
      <div class="flex justify-center items-center py-10">
            <div class="bg-yellow-400 p-10 rounded-xl shadow-2xl w-full max-w-md">
                <!-- Ícono de perfil -->
            

                <!-- Mensajes de sesión -->
                <x-auth-session-status class="text-center mb-4 text-sm text-black" :status="session('status')" />

                <form wire:submit.prevent="login" class="flex flex-col gap-4">
                

                <!-- Espacio superior -->
                <div class="mb-4">
                    <label class="text-black font-semibold text-sm">✪ Nombre de Usuario</label>
                    <input type="email" wire:model="email" required class="w-full mt-3 px-4 py-3 bg-black text-white placeholder-white rounded focus:outline-none" placeholder="Nombre completo" style="background-color: #000; color: #fff;">
                </div>

                <!-- Espacio entre campos -->
                <div class="my-4">
                    <label class="text-black font-semibold text-sm">✪ Contraseña</label>
                    <input type="password" wire:model="password" required class="w-full mt-3 px-4 py-3 bg-black text-white placeholder-white rounded focus:outline-none" placeholder="Contraseña" style="background-color: #000; color: #fff;">
                </div>

                <!-- Espacio inferior -->
                <div class="mb-4">
                    <!-- Recordarme -->
                    <div class="flex items-center gap-2">
                        <input wire:model="remember" type="checkbox" id="remember" class="accent-black">
                        <label for="remember" class="text-black text-sm">Recordarme</label>
                    </div>

                    <!-- Enlaces y botón -->
                    <div class="flex justify-between items-center text-sm text-black">
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="hover:underline">¿Has olvidado tu contraseña?</a>
                        @endif
                        
                    </div>

                    <div
                    class="bg-black text-white font-semibold py-2 mt-4 rounded hover:bg-zinc-800 transition w-full"
                    style="background-color: #000; color: #fff;">
                    <button type="submit" class="w-full text-center">
                        <flux:link variant="primary" type="submit" class="w-full" >{{ __('INICIAR SECCION') }}</flux:link>
                    </button>             
                    </div>

                    <!-- Espacio adicional -->
                    <div class="my-4"></div>
                </div>   
                </form>
                <div class="mb-4"></div>
            
                @if (Route::has('register'))
                    <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-black">
                    {{ __('¿No tienes una cuenta?') }}
                    
                    <flux:link :href="route('register')" wire:navigate class="text-black">{{ __('RESISTRASE') }}</flux:link>
                    </div>
                @endif
            </div>
        </div>
    </div>


    <div class="my-6"></div>

    <!-- Footer -->
     <footer class="bg-black text-white text-center py-4">
        <div class="bg-black rounded px-4 py-2 inline-block">
            <p class="text-2xl text-white font-bold">CONTACTO</p>
        </div>
        <div class="flex justify-center my-2">
            <img src="images/F.T.W.PNG" alt="Logo de contacto con letras F T W en fondo blanco, transmite un tono profesional y amigable" style="height: 40px;">
        </div>
    </footer>
    @livewireScripts
</div>
