<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered(($user = User::create($validated))));

        Auth::login($user);

        $this->redirectIntended(route('dashboard', absolute: false), navigate: true);
    }
};
?>

<!-- Fondo con imagen de panadería -->
<div class="min-h-screen bg-cover bg-center flex flex-col items-center justify-center">
        <style>
            body {
                background: url('images/page-0001.jpg') no-repeat center center fixed;
                background-size: cover;
                font-family: sans-serif;
            }
        </style>
    <!-- Contenedor amarillo -->
    <div class="bg-yellow-500 p-8 rounded-lg shadow-lg w-full max-w-md">
        <div class="flex justify-center mb-4">
            <img src="images/logo2.png" alt="Happy Logo" class="h-16">
        </div>
        <h1 class="text-4xl font-bold text-black text-center mb-6">
            <span class="resize-none" style="font-size: 2.5rem;">RESISTRASE</span>
        </h1>

        <h2 class="text-center text-xl font-bold text-black mb-2">Crear su cuenta</h2>
        <p class="text-center text-sm text-black mb-8">Ingrese sus datos personales a continuación para crear su cuenta</p>

        <form wire:submit="register" class="flex flex-col space-y-8">
            <!-- Nombre -->
            <div class="mb-4">
            <label class="text-black font-semibold text-sm mb-2 block">✪ Nombre de Usuario</label>
            <input type="text" wire:model="name" required class="w-full mt-1 px-4 py-3 bg-black text-white placeholder-white rounded focus:outline-none" placeholder="Nombre completo" style="background-color: #000; color: #fff;">
            </div>

            <!-- Correo -->
            <div class="mb-4">
            <label class="text-black font-semibold text-sm mb-2 block">✪ Dirección de correo electrónico</label>
            <input type="email" wire:model="email" required class="w-full mt-1 px-4 py-3 bg-black text-white placeholder-white rounded focus:outline-none" placeholder="correo@ejemplo.com" style="background-color: #000; color: #fff;">
            </div>

            <!-- Contraseña -->
            <div class="mb-4">
            <label class="text-black font-semibold text-sm mb-2 block">✪ Contraseña</label>
            <input type="password" wire:model="password" required class="w-full mt-1 px-4 py-3 bg-black text-white placeholder-white rounded focus:outline-none" placeholder="Contraseña" style="background-color: #000; color: #fff;">
            </div>

            <!-- Confirmar contraseña -->
            <div class="mb-4">
            <label class="text-black font-semibold text-sm mb-2 block">✪ Confirmar Contraseña</label>
            <input type="password" wire:model="password_confirmation" required class="w-full mt-1 px-4 py-3 bg-black text-white placeholder-white rounded focus:outline-none" placeholder="Repite tu contraseña" style="background-color: #000; color: #fff;">
            </div>

            <div
                 class="bg-black text-white font-semibold py-2 mt-4 rounded hover:bg-zinc-800 transition w-full"
                 style="background-color: #000; color: #fff;">
                 <button type="submit" variant="primary" class="w-full">
                 <flux:link >{{ __('CREAR UNA CUENTA') }}</flux:link>
                 </button>
            </div>

        
        </form>

        <p class="text-center text-sm text-black mt-4">
            ¿Ya tienes una cuenta?
            <a href="{{ route('login') }}" class="text-black font-semibold hover:underline">iniciar sesión</a>
        </p>
    </div>

    <!-- Espacio antes del pie de página -->
    <div class="my-6"></div>

    <!-- Pie de página con redes -->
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
