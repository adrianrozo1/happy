<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;

new class extends Component {
    public string $name = '';
    public string $email = '';

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $this->name = Auth::user()->name;
        $this->email = Auth::user()->email;
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($user->id)
            ],
        ]);

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        $this->dispatch('profile-updated', name: $user->name);
    }

    /**
     * Send an email verification notification to the current user.
     */
    public function resendVerificationNotification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));

            return;
        }

        $user->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }
}; ?>

<section class="w-full">
    <div class="flex items-center justify-between px-6 py-3 bg-black">
        <!-- Logo -->
        <div class="flex items-center space-x-4">
            <img src="{{ asset('images/logo1.png') }}" alt="Logo Happy" class="h-10 w-10 object-contain">
        </div>

        <!-- Navegación -->
        <nav class="flex items-center space-x-4">
            <a href="#" class="bg-yellow-400 text-black font-bold px-4 py-2 rounded hover:bg-yellow-300">INICIO</a>
            <a href="" class="bg-yellow-400 text-black font-bold px-4 py-2 rounded hover:bg-yellow-300">PRODUCTOS</a>
            <a href="#" class="bg-yellow-400 text-black font-bold px-4 py-2 rounded hover:bg-yellow-300">BLOG</a>
            <a href="#" class="bg-yellow-400 text-black font-bold px-4 py-2 rounded hover:bg-yellow-300">NOSOTROS</a>
        </nav>

        <!-- Buscador + iconos -->
        <div class="flex items-center space-x-4">
            <!-- Input búsqueda -->
            <div class="relative">
                <input type="text" placeholder="Buscar..." class="bg-yellow-400 text-black px-3 py-1 pr-8 rounded-md placeholder-black w-40 focus:outline-none">
                <span class="absolute right-2 top-1/2 transform -translate-y-1/2 text-black">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2" fill="none"/>
                        <line x1="16.5" y1="16.5" x2="21" y2="21" stroke="currentColor" stroke-width="2"/>
                    </svg>
                </span>
            </div>

            <!-- Iconos -->
            <a href="#" class="bg-yellow-400 text-black font-bold px-2 py-2 rounded hover:bg-yellow-300 flex items-center">
                <img src="{{ asset('images/login.png') }}" alt="login" class="h-6 w-6 object-contain">
            </a>
            <a href="#" class="bg-yellow-400 text-black font-bold px-2 py-2 rounded hover:bg-yellow-300 flex items-center">
                <img src="{{ asset('images/carrito.png') }}" alt="carrito" class="h-6 w-6 object-contain">
            </a>
        </div>
    </div>

<section class="min-h-screen flex flex-col items-center justify-center relative py-12 text-center">
    <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/base1.jpg') }}" alt="Fondo Lo Más Comprado" class="w-full h-full object-cover">
    </div> 

    <div class="bg-yellow-400 p-4 rounded-lg shadow-lg p-10 h-150 flex flex-col items-center justify-center relative z-10 text-black">
        <div class="flex justify-center mb-4">
            <img src="{{ asset('images/logo2.png') }}" alt="Happy Pan y Cafe logo" class="h-16">
        </div>

        <x-settings.layout :heading="__('Perfil')" :subheading="__('Actualice su nombre y dirección de correo electrónico')">
            <form wire:submit="updateProfileInformation" class="my-6 w-full space-y-6">
                <flux:input wire:model="name" :label="__('Nombre')" type="text" required autofocus autocomplete="name" 
                    class="bg-black text-black placeholder-black border-none focus:ring-yellow-300" />

                <div>
                    <flux:input wire:model="email" :label="__('Correo')" type="email" required autocomplete="email" 
                        class="bg-black text-black placeholder-black border-none focus:ring-yellow-300" />

                    @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !auth()->user()->hasVerifiedEmail())
                        <div>
                            <flux:text class="mt-4">
                                {{ __('Your email address is unverified.') }}
                                <flux:link class="text-sm cursor-pointer underline" wire:click.prevent="resendVerificationNotification">
                                    {{ __('Click here to re-send the verification email.') }}
                                </flux:link>
                            </flux:text>

                            @if (session('status') === 'verification-link-sent')
                                <flux:text class="mt-2 font-medium !text-green-600">
                                    {{ __('A new verification link has been sent to your email address.') }}
                                </flux:text>
                            @endif
                        </div>
                    @endif
                </div>

                <div class="flex items-center gap-4">
                    <div class="flex items-center justify-end w-full">
                        <flux:button variant="primary" type="submit" class="w-full bg-black text-yellow-400 hover:bg-gray-800">
                            {{ __('Ahorrar') }}
                        </flux:button>
                    </div>

                    <x-action-message class="me-3" on="profile-updated">
                        {{ __('Saved.') }}
                    </x-action-message>
                </div>
            </form>

            <livewire:settings.delete-user-form />
        </x-settings.layout>
        <div class="my-6"></div>
    </div>
</section>
<footer class="bg-black text-white text-center py-4">
    <div class="bg-black rounded px-4 py-2 inline-block">
        <p class="text-2xl text-white font-bold">CONTACTO</p>
    </div>
    <div class="flex justify-center my-2">
        <img src="{{ asset('images/F.T.W.png') }}" alt="Logo de contacto con letras F T W en fondo blanco, transmite un tono profesional y amigable" style="height: 40px;">
    </div>
</footer>
