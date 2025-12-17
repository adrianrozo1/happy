<x-layouts.app.header :title="__('Dashboard')">
  

        <!-- Encabezado estilo Happy Pan y Café -->
<header class="w-full bg-black text-white shadow-md">
    
</header>

<!-- Lo más comprado -->
<section class="relative py-12 text-center text-white">
    <!-- Imagen de fondo -->
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/base1.jpg') }}" alt="Fondo Lo Más Comprado" class="w-full h-full object-cover">
    </div>

    <!-- Contenido encima de la imagen -->
    <div class="relative z-10 max-w-7xl mx-auto">
        <div class="flex justify-center space-x-6 my-6">
            <img src="{{ asset('images/logo2.png') }}" alt="Logo Happy Pan y Café" class="h-24 w-24 object-contain">
            <img src="{{ asset('images/F.T.W.png') }}" alt="Logo FTW" class="h-24 w-24 object-contain">
        </div>
        <div class="flex justify-center space-x-6 my-6" id="slider-images">
            <img src="{{ asset('images/Imagen1.png') }}" alt="Imagen 1" class="object-contain rounded-lg slider-img ring-4 ring-yellow-400 transition" style="height: 20rem;">
            <img src="{{ asset('images/Imagen2.png') }}" alt="Imagen 2" class="object-contain rounded-lg slider-img ring-4 ring-transparent transition" style="height: 20rem;">
            <img src="{{ asset('images/Imagen3.png') }}" alt="Imagen 3" class="object-contain rounded-lg slider-img ring-4 ring-transparent transition" style="height: 20rem;">
        </div>

        <div class="flex justify-center items-center space-x-3 mt-4 mb-8" id="slider-buttons">
            <button class="w-4 h-4 bg-white rounded-full inline-block focus:outline-none ring-2 ring-yellow-400 transition" aria-label="Seleccionar 1"></button>
            <button class="w-4 h-4 bg-white rounded-full inline-block focus:outline-none ring-2 ring-transparent hover:ring-yellow-400 transition" aria-label="Seleccionar 2"></button>
            <button class="w-4 h-4 bg-white rounded-full inline-block focus:outline-none ring-2 ring-transparent hover:ring-yellow-400 transition" aria-label="Seleccionar 3"></button>
        </div>
        <script>
            // Slider funcionalidad: resalta la imagen seleccionada
            const images = document.querySelectorAll('#slider-images .slider-img');
            const buttons = document.querySelectorAll('#slider-buttons button');

            buttons.forEach((btn, idx) => {
                btn.addEventListener('click', function() {
                    // Resalta solo la imagen correspondiente
                    images.forEach((img, i) => {
                        img.classList.remove('ring-yellow-400');
                        img.classList.add('ring-transparent');
                        if (i === idx) {
                            img.classList.remove('ring-transparent');
                            img.classList.add('ring-yellow-400');
                        }
                    });
                    // Actualiza el anillo de selección del botón
                    buttons.forEach(b => b.classList.remove('ring-yellow-400'));
                    this.classList.add('ring-yellow-400');
                });
            });

            // Función para cambiar imagen del producto
                function cambiarImagen(index) {
                    const inputFile = document.createElement('input');
                    inputFile.type = 'file';
                    inputFile.accept = 'image/*';
                    inputFile.onchange = e => {
                        const file = e.target.files[0];
                        if (!file) return;
                        const reader = new FileReader();
                        reader.onload = function(event) {
                            const img = document.getElementById('producto-imagen-' + index);
                            img.src = event.target.result;
                            img.alt = "Imagen modificada del producto " + (index + 1);
                        };
                        reader.readAsDataURL(file);
                    };
                    inputFile.click();
                }
            function cambiarNombre(index) {
                    const nombreActual = document.getElementById('producto-nombre-' + index).textContent;
                    const nuevoNombre = prompt("Introduce el nuevo nombre del producto:", nombreActual);
                    if (nuevoNombre !== null && nuevoNombre.trim() !== '') {
                        document.getElementById('producto-nombre-' + index).textContent = nuevoNombre.trim();
                    }
                }
        </script>
        <h2 class="text-3xl font-bold text-yellow-400 mb-8">LO MÁS COMPRADO</h2>
        
        
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-3 gap-6 px-4 md:px-8 bg-yellow-400/60 text-white rounded-xl p-6">
            
            @php
                $productos = [
                    ['nombre' => 'Cupcake de zanahoria', 'imagen' => 'cupcake.png'],
                    ['nombre' => 'Pay de limón', 'imagen' => 'pay de limon.png'],
                    ['nombre' => 'Milkyway', 'imagen' => 'milky.jpg'],                  
                    ['nombre' => 'Galletas de fresa', 'imagen' => 'galleta de fresa.png'],
                    ['nombre' => 'Ensalada', 'imagen' => 'ensalada.jpg'],
                    ['nombre' => 'Parfait', 'imagen' => 'parfait.jpg'],
                ];
            @endphp

                @foreach ($productos as $index => $producto)
                    <div class="bg-black/90 backdrop-blur-sm shadow-xl rounded-xl overflow-hidden hover:scale-105 transition-transform">
                        <img src="{{ asset('images/' . $producto['imagen']) }}" alt="{{ $producto['nombre'] }}" class="w-full h-40 object-cover" id="producto-imagen-{{ $index }}">
                        <div class="p-3 text-yellow-400 font-semibold" id="producto-nombre-{{ $index }}">{{ $producto['nombre'] }}</div>
                        <div class="flex justify-center space-x-2 p-2">
                            <button onclick="cambiarImagen({{ $index }})" class="bg-yellow-500 text-black px-2 py-1 rounded">Cambiar Imagen</button>
                            <button onclick="cambiarNombre({{ $index }})" class="bg-yellow-500 text-black px-2 py-1 rounded">Cambiar Nombre</button>
                        </div>
                    </div>
                @endforeach
        </div>
    </div>
    
</section>
<section class="relative py-12 bg-cover bg-center" style="background-image: url('{{ asset('images/Imagen1.png') }}')">
    <div class="absolute inset-0 bg-black/50"></div>
    <div class="relative z-10 max-w-4xl mx-auto px-4 flex flex-col md:flex-row items-center justify-center text-white">
        <!-- Letrero -->
        <div class="md:w-1/2 w-full mb-6 md:mb-0 md:mr-8">
            <h2 class="text-4xl font-extrabold text-yellow-500 mb-6 text-center">BLOG</h2>
            <div class="bg-yellow-400 p-4 rounded-xl text-black text-lg font-semibold shadow-lg flex items-center space-x-4">
                <img src="{{ asset('images/login1.png') }}" alt="blog" class="max-h-32 rounded-xl object-contain mr-4">
                <span>
                    Para este fin de año no se puede perder esta delicia: pan relleno con su gran relleno de jamón, queso, jamón ahumado, tocineta...
                </span>
            </div>
        </div>
    </div>
    <div class="relative z-10">
        <section class="text-white py-12 px-4 text-center">
            <!-- Título -->
            <h2 class="text-2xl md:text-3xl font-bold bg-black inline-block px-6 py-2 mb-6">OPINIONES</h2>

            <!-- Formulario -->
            <form action="#" method="POST" class="mb-10">
                @csrf
                <div class="flex flex-col md:flex-row items-center justify-center gap-4 mb-4">
                    <input type="text" name="nombre" placeholder="Escribe tu nombre completo"
                        class="px-4 py-2 w-full md:w-1/4 bg-black text-white placeholder-white font-semibold rounded focus:outline-none">

                    <input type="text" name="comentario" placeholder="Dejar un comentario"
                        class="px-4 py-2 w-full md:w-1/2 bg-black text-white placeholder-white font-semibold rounded focus:outline-none">

                    <button type="submit"
                            class="bg-black text-white font-bold px-4 py-2 rounded hover:bg-yellow-500 hover:text-black transition">
                        COMENTAR
                    </button>
                </div>
            </form>

            <!-- Opiniones existentes -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-6xl mx-auto">
                <!-- Opinión 1 -->
                <div class="space-y-2">
                    <div class="bg-black text-white font-bold px-4 py-2 rounded">Juliana López</div>
                    <div class="bg-black text-white px-4 py-4 rounded">
                        Sus paquetes son ideales <br>para regalar sorpresas.
                    </div>
                </div>

                <!-- Opinión 2 -->
                <div class="space-y-2">
                    <div class="bg-black text-white font-bold px-4 py-2 rounded">Emilio Orozco</div>
                    <div class="bg-black text-white px-4 py-4 rounded">
                        Entregan a tiempo y con <br>buena calidad cada postre.
                    </div>
                </div>

                <!-- Opinión 3 -->
                <div class="space-y-2">
                    <div class="bg-black text-white font-bold px-4 py-2 rounded">Valentina Gómez</div>
                    <div class="bg-black text-white px-4 py-4 rounded">
                        Tienen ricos sabores y los <br>productos llegan a tiempo
                    </div>
                </div>
            </div>
        </section>
    </div>
</section>

        <!-- Footer -->
    <footer class="bg-black text-white text-center py-4">
        <div class="bg-black rounded px-4 py-2 inline-block">
            <p class="text-2xl text-white font-bold">CONTACTO</p>
        </div>
        <div class="flex justify-center my-2">
            <img src="images/F.T.W.PNG" alt="Logo de contacto con letras F T W en fondo blanco, transmite un tono profesional y amigable" style="height: 40px;">
        </div>
    </footer>
</x-layouts.app.header>
