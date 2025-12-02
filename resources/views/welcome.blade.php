<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
<<<<<<< HEAD
        <title>{{ config('app.name', 'Laravel') }}</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 min-h-screen flex flex-col">
        <header class="w-full text-sm border-b border-gray-200 dark:border-gray-700">
            @if (Route::has('login'))
                <nav class="max-w-4xl mx-auto flex items-center justify-between p-6">
                    <div class="text-xl font-semibold">
                        {{ config('app.name', 'Laravel') }}
                    </div>
                    <div class="flex items-center gap-4">
                        @auth
                        @else
                            <a href="{{ route('login') }}" class="px-4 py-2 text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white">
                                Log in
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                                    Register
                                </a>
                            @endif
                        @endauth
=======
        <title>ConnectCat - Red Social para Gatos</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap');
            body {
                font-family: 'Poppins', sans-serif;
            }
            .gradient-bg {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            }
            .gradient-text {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }
            @keyframes float {
                0%, 100% { transform: translateY(0px); }
                50% { transform: translateY(-20px); }
            }
            .float-animation {
                animation: float 3s ease-in-out infinite;
            }
        </style>
    </head>
    <body class="bg-gradient-to-br from-purple-50 to-blue-50 dark:from-gray-900 dark:to-gray-800 text-gray-900 dark:text-gray-100 min-h-screen flex flex-col">
        <header class="w-full backdrop-blur-sm bg-white/70 dark:bg-gray-900/70 border-b border-purple-200 dark:border-purple-900/50">
            @if (Route::has('login'))
                <nav class="max-w-7xl mx-auto flex items-center justify-between px-6 py-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/logo.png') }}" alt="ConnectCat Logo" class="h-10 w-10">
                        <span class="text-2xl font-bold gradient-text">ConnectCat</span>
>>>>>>> 8f476746c28b318c9004d3fbffe9ee0a901a4f3a
                    </div>
                </nav>
            @endif
        </header>

<<<<<<< HEAD
        <main class="flex-1 flex items-center justify-center p-6">
            <div class="w-full max-w-md">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-8">
                    <h2 class="text-2xl font-bold mb-6 text-center">Iniciar Sesión</h2>

                    <form action="{{ route('login') }}" method="POST" class="space-y-4">
                        @csrf

                        <div>
                            <label for="usuario" class="block text-sm font-medium mb-2">Usuario</label>
                            <input 
                                id="usuario" 
                                name="usuario" 
                                type="text" 
                                required 
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="Ingresa tu usuario"
                                value="{{ old('usuario') }}"
                            >
                            @error('usuario')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-medium mb-2">Contraseña</label>
                            <input 
                                id="password" 
                                name="password" 
                                type="password" 
                                required 
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="Ingresa tu contraseña"
                            >
                            @error('password')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <button 
                            type="submit" 
                            class="w-full px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 font-medium transition"
                        >
                            Entrar
                        </button>
                    </form>

                    <div class="mt-6 text-center">
                        <p class="text-gray-600 dark:text-gray-400">
                            ¿No tienes cuenta? 
                            <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-700 font-medium">
                                Regístrate aquí
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </main>

        <footer class="border-t border-gray-200 dark:border-gray-700 p-6 text-center text-gray-600 dark:text-gray-400 text-sm">
            <p>&copy; 2024 {{ config('app.name', 'Laravel') }}. Todos los derechos reservados.</p>
=======
        <main class="flex-1 flex items-center justify-center px-6 py-12">
            <div class="max-w-4xl mx-auto text-center">
                <!-- Logo Animado -->
                <div class="mb-8 float-animation">
                    <img src="{{ asset('images/logo.png') }}" alt="ConnectCat Logo" class="h-32 w-32 mx-auto drop-shadow-2xl">
                </div>

                <!-- Título Principal -->
                <h1 class="text-6xl md:text-7xl font-bold mb-6">
                    Bienvenido a <span class="gradient-text">ConnectCat</span>
                </h1>

                <!-- Botones de Acción -->
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mb-12">
                    <a href="{{ route('register') }}" class="px-8 py-4 gradient-bg text-white rounded-full hover:shadow-2xl transform hover:scale-105 transition font-semibold text-lg w-64">
                        Únete Ahora
                    </a>
                    <a href="{{ route('login') }}" class="px-8 py-4 bg-white dark:bg-gray-800 text-purple-700 dark:text-purple-300 border-2 border-purple-500 rounded-full hover:shadow-lg transform hover:scale-105 transition font-semibold text-lg w-64">
                        Iniciar Sesión
                    </a>
                </div>

            </div>
        </main>

        <footer class="border-t border-purple-200 dark:border-purple-900/50 backdrop-blur-sm bg-white/70 dark:bg-gray-900/70 p-6 text-center text-gray-600 dark:text-gray-400">
            <p>&copy; 2024 <span class="font-semibold text-purple-700 dark:text-purple-300">ConnectCat</span>. Todos los derechos reservados.</p>
>>>>>>> 8f476746c28b318c9004d3fbffe9ee0a901a4f3a
        </footer>
    </body>
</html>
