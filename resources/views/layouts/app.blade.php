<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Happy Pan y Café</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-yellow-50 text-black font-sans min-h-screen">

    <!-- Encabezado -->
    <header class="bg-black text-yellow-300 p-4 shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">🍞 Happy Pan y Café</h1>
            <nav class="space-x-4">
                <a href="{{ route('desserts.index') }}" class="hover:underline">Postres</a>
                <a href="{{ route('desserts.create') }}" class="hover:underline">Agregar</a>
                <a href="/" class="hover:underline">Inicio</a>
            </nav>
        </div>
    </header>

    <!-- Contenido principal -->
    <main class="container mx-auto py-8 px-4">
        @yield('content')
    </main>

    <!-- Pie de página -->
    <footer class="bg-black text-yellow-300 p-4 text-center">
        © {{ date('Y') }} Happy Pan y Café. Todos los derechos reservados.
    </footer>

</body>
</html>
