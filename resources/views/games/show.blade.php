@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12">
    <a href="{{ route('games.index') }}" class="text-blue-600 hover:underline mb-4 inline-block">← Retour au catalogue</a>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Image et infos principales -->
        <div class="md:col-span-1">
            @if ($game->cover_image_url)
                <img src="{{ $game->cover_image_url }}" alt="{{ $game->title }}" class="w-full rounded-lg shadow-lg mb-6">
            @else
                <div class="w-full h-96 bg-gray-300 rounded-lg flex items-center justify-center mb-6">
                    <span class="text-gray-500">Pas d'image</span>
                </div>
            @endif
            
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-2xl font-bold mb-4">{{ $game->title }}</h2>
                
                <div class="space-y-3 text-sm">
                    <p><strong>Genre:</strong> <span class="text-gray-600">{{ $game->genre }}</span></p>
                    <p><strong>Plateforme:</strong> <span class="text-gray-600">{{ $game->platform }}</span></p>
                    <p><strong>Année:</strong> <span class="text-gray-600">{{ $game->release_year }}</span></p>
                    <p><strong>Développeur:</strong> <span class="text-gray-600">{{ $game->developer ?? 'N/A' }}</span></p>
                    <p><strong>Éditeur:</strong> <span class="text-gray-600">{{ $game->publisher ?? 'N/A' }}</span></p>
                    
                    @if ($game->price)
                        <p class="text-lg font-bold text-green-600 pt-3 border-t">
                            {{ number_format($game->price, 2) }}€
                        </p>
                    @endif
                </div>
                
                <div class="mt-4 p-4 bg-yellow-100 rounded">
                    <span class="text-xl font-bold text-yellow-700">⭐ {{ $game->rating ? number_format($game->rating, 1) : 'Pas d\'avis' }}/10</span>
                    <p class="text-sm text-gray-600">{{ $game->reviews_count }} avis</p>
                </div>
            </div>
        </div>
        
        <!-- Description et avis -->
        <div class="md:col-span-2">
            <div class="bg-white rounded-lg shadow p-6 mb-8">
                <h3 class="text-2xl font-bold mb-4">Description</h3>
                <p class="text-gray-700 leading-relaxed">
                    {{ $game->description ?? 'Aucune description disponible.' }}
                </p>
            </div>

            <!-- Avis utilisateurs -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-2xl font-bold mb-6">Avis ({{ $game->reviews_count }})</h3>
                
                @auth
                    <!-- Formulaire pour ajouter un avis -->
                    <form action="{{ route('reviews.store', $game) }}" method="POST" class="mb-8 p-4 bg-gray-50 rounded">
                        @csrf
                        <div class="mb-4">
                            <label for="rating" class="block font-medium mb-2">Votre note</label>
                            <select name="rating" id="rating" class="w-full px-3 py-2 border rounded" required>
                                <option value="">Sélectionner une note</option>
                                @for ($i = 1; $i <= 10; $i++)
                                    <option value="{{ $i }}">{{ $i }}/10</option>
                                @endfor
                            </select>
                            @error('rating')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="mb-4">
                            <label for="comment" class="block font-medium mb-2">Votre avis (optionnel)</label>
                            <textarea name="comment" id="comment" rows="4" class="w-full px-3 py-2 border rounded"
                                      placeholder="Partagez votre avis sur ce jeu..."></textarea>
                            @error('comment')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                            Publier mon avis
                        </button>
                    </form>
                @else
                    <p class="text-gray-600 mb-6">
                        <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Connectez-vous</a> 
                        pour ajouter un avis.
                    </p>
                @endauth

                <!-- Liste des avis -->
                <div class="space-y-4">
                    @forelse ($game->reviews as $review)
                        <div class="border-l-4 border-blue-600 pl-4 py-2">
                            <div class="flex items-start justify-between mb-2">
                                <div>
                                    <p class="font-bold">{{ $review->user->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $review->created_at->diffForHumans() }}</p>
                                </div>
                                <span class="text-yellow-500 font-bold">⭐ {{ $review->rating }}/10</span>
                            </div>
                            
                            @if ($review->comment)
                                <p class="text-gray-700">{{ $review->comment }}</p>
                            @endif
                            
                            @can('delete', $review)
                                <form action="{{ route('reviews.destroy', $review) }}" method="POST" class="mt-2">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 text-sm hover:underline">
                                        Supprimer
                                    </button>
                                </form>
                            @endcan
                        </div>
                    @empty
                        <p class="text-gray-500">Aucun avis pour le moment. Soyez le premier!</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
