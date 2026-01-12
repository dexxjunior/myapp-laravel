@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12">
    <div class="mb-8">
        <h1 class="text-4xl font-bold mb-4">Catalogue de Jeux Vidéo</h1>
        
        <!-- Recherche et Filtres -->
        <form method="GET" action="{{ route('games.index') }}" class="bg-gray-100 p-6 rounded-lg">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                <div>
                    <label for="search" class="block text-sm font-medium mb-2">Rechercher</label>
                    <input type="text" name="search" id="search" placeholder="Nom du jeu..." 
                           value="{{ request('search') }}" class="w-full px-3 py-2 border rounded-lg">
                </div>
                
                <div>
                    <label for="genre" class="block text-sm font-medium mb-2">Genre</label>
                    <select name="genre" id="genre" class="w-full px-3 py-2 border rounded-lg">
                        <option value="">Tous les genres</option>
                        @foreach ($genres as $g)
                            <option value="{{ $g }}" {{ request('genre') === $g ? 'selected' : '' }}>
                                {{ $g }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label for="platform" class="block text-sm font-medium mb-2">Plateforme</label>
                    <select name="platform" id="platform" class="w-full px-3 py-2 border rounded-lg">
                        <option value="">Toutes les plateformes</option>
                        @foreach ($platforms as $p)
                            <option value="{{ $p }}" {{ request('platform') === $p ? 'selected' : '' }}>
                                {{ $p }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="flex items-end">
                    <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                        Filtrer
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Grille de jeux -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse ($games as $game)
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                @if ($game->cover_image_url)
                    <img src="{{ $game->cover_image_url }}" alt="{{ $game->title }}" class="w-full h-64 object-cover">
                @else
                    <div class="w-full h-64 bg-gray-300 flex items-center justify-center">
                        <span class="text-gray-500">Pas d'image</span>
                    </div>
                @endif
                
                <div class="p-4">
                    <a href="{{ route('games.show', $game) }}" class="text-lg font-bold hover:text-blue-600">
                        {{ $game->title }}
                    </a>
                    
                    <p class="text-sm text-gray-600 mt-2">
                        <strong>Genre:</strong> {{ $game->genre }}<br>
                        <strong>Plateforme:</strong> {{ $game->platform }}<br>
                        <strong>Année:</strong> {{ $game->release_year }}
                    </p>
                    
                    <div class="mt-3 flex items-center justify-between">
                        <span class="text-yellow-500 font-bold">
                            ⭐ {{ $game->rating ? number_format($game->rating, 1) : 'N/A' }}/10
                        </span>
                        @if ($game->price)
                            <span class="text-green-600 font-bold">{{ number_format($game->price, 2) }}€</span>
                        @endif
                    </div>
                    
                    <a href="{{ route('games.show', $game) }}" class="mt-4 block w-full bg-blue-600 text-white text-center py-2 rounded hover:bg-blue-700">
                        Détails
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <p class="text-gray-500 text-lg">Aucun jeu trouvé.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $games->links() }}
    </div>
</div>
@endsection
