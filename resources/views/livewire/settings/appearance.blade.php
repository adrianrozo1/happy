<section class="w-full bg-white">
    <div class="flex items-center justify-between px-6 py-3 bg-black">
        <!-- Logo -->
        <div class="flex items-center space-x-4 bg-black">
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
            <a href="#" class="bg-yellow-400 px-2 py-2 rounded hover:bg-yellow-300 flex items-center">
                <img src="{{ asset('images/login.png') }}" alt="login" class="h-6 w-6 object-contain">
            </a>
            <a href="#" class="bg-yellow-400 px-2 py-2 rounded hover:bg-yellow-300 flex items-center">
                <img src="{{ asset('images/carrito.png') }}" alt="carrito" class="h-6 w-6 object-contain">
            </a>
        </div>
    </div>


    <div class="min-h-screen flex flex-col items-center justify-center relative py-12 text-center text-black">
        <!-- Fondo imagen completa -->
        <img src="{{ asset('images/base1.jpg') }}" alt="Fondo Lo Más Comprado" class="absolute inset-0 w-full h-full object-cover z-0">

        <!-- Contenedor Configuración -->
        <div class="bg-yellow-400 p-4 rounded-lg shadow-lg p-10 h-100 flex flex-col items-center justify-center relative z-10 text-black">
    

            <div class="flex justify-center mb-4">
                <img src="{{ asset('images/logo2.png') }}" alt="Happy Pan y Cafe logo" class="h-16">
            </div>

            @include('partials.settings-heading')

            <x-settings.layout :heading="__('Apariencia')" :subheading=" __('Actualiza las preferencias visuales de tu cuenta')">
                <flux:radio.group x-data variant="segmented" x-model="$flux.appearance" class="text-black">
                    <flux:radio value="light" icon="sun" class="text-black">{{ __('Claro') }}</flux:radio>
                    <flux:radio value="dark" icon="moon" class="text-black">{{ __('Oscuro') }}</flux:radio>
                    <flux:radio value="system" icon="computer-desktop" class="text-black">{{ __('Sistema') }}</flux:radio>
                </flux:radio.group>
            </x-settings.layout>
        </div>

</div>
<footer class="bg-black text-white text-center py-4 w-full z-10 relative fixed bottom-0 left-0">
    <div class="bg-black rounded px-4 py-2 inline-block">
        <p class="text-2xl font-bold">CONTACTO</p>
    </div>
    <div class="flex justify-center my-2">
        <img src="{{ asset('images/F.T.W.png') }}" alt="Logo de contacto con letras F T W" class="h-10">
    </div>
</footer>
</section>


