<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    @include('partials.head')
</head>
<body class="min-h-screen bg-white dark:bg-zinc-800">
    
        <div class="flex items-center justify-between px-6 py-3 bg-black">
            <!-- Sidebar Toggle (Mobile) -->
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <!-- Logo -->
            <div class="flex items-center space-x-4">
                <img src="{{ asset('images/logo1.png') }}" alt="Logo Happy" class="h-10 w-10 object-contain">
            </div>
            <!-- Navegación -->
            <nav class="flex items-center space-x-4">
                <a href="#" class="bg-yellow-400 text-black font-bold px-4 py-2 rounded hover:bg-yellow-300">INICIO</a>
                <a href="#" class="bg-yellow-400 text-black font-bold px-4 py-2 rounded hover:bg-yellow-300">PRODUCTOS</a>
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
                <a href="{{ route('register') }}" class="bg-yellow-400 text-black font-bold px-2 py-2 rounded hover:bg-yellow-300 flex items-center">
                    <img src="{{ asset('images/login.png') }}" alt="login" class="h-6 w-6 object-contain">
                </a>
                <a href="#" class="bg-yellow-400 text-black font-bold px-2 py-2 rounded hover:bg-yellow-300 flex items-center">
                    <img src="{{ asset('images/carrito.png') }}" alt="carrito" class="h-6 w-6 object-contain">
                </a>
            </div>

            <!-- Desktop User Menu -->
            <flux:dropdown position="top" align="end">
                <flux:profile
                    class="cursor-pointer flex items-center space-x-4"
                    :initials="auth()->user()->initials()"
                />
                <flux:menu class="bg-black text-yellow-400">
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm bg-black">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span class="flex h-full w-full items-center justify-center rounded-lg bg-black text-yellow-400">
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>
                                <div class="grid flex-1 text-start text-sm leading-tight text-yellow-400">
                                    <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                    <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item 
                            :href="route('settings.profile')" 
                            icon="cog" 
                            wire:navigate
                            class="w-full bg-black text-white hover:text-yellow-300 hover:bg-zinc-800">
                            {{ __('Ajustes') }}
                        </flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item 
                            as="button" 
                            type="submit" 
                            icon="arrow-right-start-on-rectangle" 
                            class="w-full bg-black text-white hover:text-yellow-300 hover:bg-zinc-800">
                            {{ __('cerrar sesión') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </div>

    <!-- Mobile Menu -->
    <flux:sidebar stashable sticky class="lg:hidden border-e border-yellow-400 bg-yellow-100 dark:border-yellow-600 dark:bg-yellow-900">
        <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />
        <a href="{{ route('dashboard') }}" class="ms-1 flex items-center space-x-2 rtl:space-x-reverse" wire:navigate>
            <x-app-logo />
        </a>
        <flux:spacer />
    </flux:sidebar>

    {{ $slot }}

    @fluxScripts
</body>
</html>
