@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-900 via-blue-800 to-purple-900">
    <!-- Hero Section -->
    <div class="relative overflow-hidden">
        <div class="absolute inset-0 bg-black opacity-40"></div>
        <div class="relative container mx-auto px-4 py-24">
            <div class="text-center text-white">
                <h1 class="text-6xl font-bold mb-6">GameHub</h1>
                <p class="text-2xl mb-8">Découvrez et explorez les meilleurs jeux vidéo</p>
                <a href="{{ route('games.index') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-8 rounded-lg text-lg">
                    Explorer le catalogue →
                </a>
            </div>
        </div>
    </div>

    <!-- Featured Games Section -->
    <div class="bg-white">
        <div class="container mx-auto px-4 py-16">
            <h2 class="text-4xl font-bold mb-12 text-center">Jeux en Vedette</h2>
            
            @php
                $featuredGames = \App\Models\Game::featured()->take(4)->get();
            @endphp
            
            @if($featuredGames->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($featuredGames as $game)
                        <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-2xl transition-shadow">
                            @if ($game->cover_image_url)
                                <img src="{{ $game->cover_image_url }}" alt="{{ $game->title }}" class="w-full h-64 object-cover">
                            @else
                                <div class="w-full h-64 bg-gray-300 flex items-center justify-center">
                                    <span class="text-gray-500">Pas d'image</span>
                                </div>
                            @endif
                            
                            <div class="p-4">
                                <div class="mb-2 inline-block bg-yellow-200 text-yellow-800 px-2 py-1 rounded text-xs font-bold">
                                    EN VEDETTE
                                </div>
                                <a href="{{ route('games.show', $game) }}" class="text-lg font-bold hover:text-blue-600 block">
                                    {{ $game->title }}
                                </a>
                                <p class="text-sm text-gray-600 mt-2">{{ $game->genre }}</p>
                                <div class="mt-3">
                                    <span class="text-yellow-500 font-bold">⭐ {{ $game->rating ? number_format($game->rating, 1) : 'N/A' }}/10</span>
                                </div>
                                <a href="{{ route('games.show', $game) }}" class="mt-4 block w-full bg-blue-600 text-white text-center py-2 rounded hover:bg-blue-700">
                                    Détails
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-center text-gray-500 text-lg py-12">Aucun jeu en vedette pour le moment.</p>
            @endif
        </div>
    </div>

    <!-- Categories Section -->
    <div class="container mx-auto px-4 py-16">
        <h2 class="text-4xl font-bold mb-12 text-center text-white">Parcourir par Catégorie</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <a href="{{ route('games.index') }}" class="bg-white bg-opacity-10 backdrop-blur-md border border-white border-opacity-20 rounded-lg p-8 text-white text-center hover:bg-opacity-20 transition-all cursor-pointer">
                <h3 class="text-2xl font-bold mb-2">🕹️ Tous les Jeux</h3>
                <p class="text-white text-opacity-80">Accédez à notre catalogue complet</p>
            </a>

            <a href="{{ route('games.index') }}?platform=PC" class="bg-white bg-opacity-10 backdrop-blur-md border border-white border-opacity-20 rounded-lg p-8 text-white text-center hover:bg-opacity-20 transition-all cursor-pointer">
                <h3 class="text-2xl font-bold mb-2">💻 PC</h3>
                <p class="text-white text-opacity-80">Jeux PC exclusifs</p>
            </a>

            <a href="{{ route('games.index') }}?platform=PS5" class="bg-white bg-opacity-10 backdrop-blur-md border border-white border-opacity-20 rounded-lg p-8 text-white text-center hover:bg-opacity-20 transition-all cursor-pointer">
                <h3 class="text-2xl font-bold mb-2">🎮 PlayStation 5</h3>
                <p class="text-white text-opacity-80">Jeux PS5</p>
            </a>

            <a href="{{ route('games.index') }}?platform=Xbox%20Series%20X" class="bg-white bg-opacity-10 backdrop-blur-md border border-white border-opacity-20 rounded-lg p-8 text-white text-center hover:bg-opacity-20 transition-all cursor-pointer">
                <h3 class="text-2xl font-bold mb-2">🎯 Xbox Series X</h3>
                <p class="text-white text-opacity-80">Jeux Xbox</p>
            </a>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-black bg-opacity-40 text-white text-center py-8 border-t border-white border-opacity-10">
        <p>&copy; 2025 GameHub - Votre destination pour les jeux vidéo. Tous droits réservés.</p>
    </footer>
</div>
@endsection
