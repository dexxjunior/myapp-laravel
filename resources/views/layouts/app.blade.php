<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', 'GameHub - Site de Jeux Vidéo')</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-figtree antialiased">
        <div class="min-h-screen bg-gray-50">
            <!-- Navigation -->
            <nav class="bg-white shadow-lg">
                <div class="container mx-auto px-4 py-4">
                    <div class="flex justify-between items-center">
                        <a href="{{ route('home') }}" class="text-2xl font-bold text-blue-600">
                            🎮 GameHub
                        </a>
                        
                        <div class="flex space-x-4 items-center">
                            <a href="{{ route('games.index') }}" class="text-gray-700 hover:text-blue-600 font-medium">
                                Catalogue
                            </a>
                            <a href="{{ route('games.featured') }}" class="text-gray-700 hover:text-blue-600 font-medium">
                                En Vedette
                            </a>
                            
                            @auth
                                <div class="relative group">
                                    <button class="text-gray-700 hover:text-blue-600 font-medium">
                                        {{ Auth::user()->name }}
                                    </button>
                                    <div class="absolute right-0 mt-2 w-48 bg-white rounded shadow-lg hidden group-hover:block">
                                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-50">
                                            Profil
                                        </a>
                                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                                            @csrf
                                            <button type="submit" class="block w-full text-left px-4 py-2 text-gray-700 hover:bg-blue-50">
                                                Déconnexion
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @else
                                <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600 font-medium">
                                    Connexion
                                </a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                                        S'inscrire
                                    </a>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Flash Messages -->
            @if ($errors->any())
                <div class="container mx-auto px-4 mt-4">
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @if (session('success'))
                <div class="container mx-auto px-4 mt-4">
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            <!-- Main Content -->
            <main>
                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="bg-gray-800 text-white py-8 mt-16">
                <div class="container mx-auto px-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                        <div>
                            <h3 class="text-lg font-bold mb-4">À Propos</h3>
                            <p class="text-gray-400">GameHub est votre destination ultime pour découvrir et explorer les meilleurs jeux vidéo de tous les genres et plateformes.</p>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold mb-4">Navigation</h3>
                            <ul class="space-y-2 text-gray-400">
                                <li><a href="{{ route('games.index') }}" class="hover:text-white">Tous les jeux</a></li>
                                <li><a href="{{ route('games.featured') }}" class="hover:text-white">Jeux en vedette</a></li>
                                <li><a href="{{ route('home') }}" class="hover:text-white">Accueil</a></li>
                            </ul>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold mb-4">Contact</h3>
                            <p class="text-gray-400">Email: info@gamehub.local</p>
                            <p class="text-gray-400">Téléphone: +33 (0)1 23 45 67 89</p>
                        </div>
                    </div>
                    <div class="border-t border-gray-700 pt-8 text-center text-gray-400">
                        <p>&copy; 2025 GameHub. Tous droits réservés.</p>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
