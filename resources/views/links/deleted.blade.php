@extends('layouts.app')

@section('title', 'Liens Supprimés')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-12">
    
    <!-- Messages Flash -->
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 rounded-lg">
            <div class="flex items-center">
                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                <p class="text-green-700 font-medium">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <header class="mb-8">
        <nav class="flex items-center space-x-2 text-stone-400 text-sm mb-4 font-medium">
            <a href="{{ route('dashboard') }}" class="hover:text-orange-500 transition">Dashboard</a>
            <span>/</span>
            <span class="text-stone-900">Liens supprimés</span>
        </nav>
        <h1 class="text-4xl font-extrabold text-stone-900 tracking-tight">Corbeille</h1>
        <p class="text-stone-500 mt-2">{{ $deletedLinks->count() }} lien(s) supprimé(s)</p>
    </header>

    @if($deletedLinks->isEmpty())
        <div class="text-center py-16">
            <i class="fas fa-trash-alt text-6xl text-stone-300 mb-4"></i>
            <h3 class="text-xl font-semibold text-stone-600 mb-2">Aucun lien supprimé</h3>
            <p class="text-stone-500">La corbeille est vide.</p>
        </div>
    @else
        <div class="grid gap-6">
            @foreach($deletedLinks as $link)
                <div class="organic-card bg-white p-6 border border-stone-200">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <h3 class="text-xl font-bold text-stone-900 mb-2">{{ $link->titre }}</h3>
                            <a href="{{ $link->url }}" target="_blank" class="text-orange-600 hover:text-orange-700 text-sm mb-3 block">
                                <i class="fas fa-external-link-alt mr-1"></i> {{ $link->url }}
                            </a>
                            <div class="flex items-center text-sm text-stone-500 space-x-4">
                                <span><i class="fas fa-user mr-1"></i> {{ $link->user->name }}</span>
                                @if($link->categorie)
                                    <span><i class="fas fa-folder mr-1"></i> {{ $link->categorie->nom }}</span>
                                @endif
                                <span><i class="fas fa-trash mr-1"></i> {{ $link->deleted_at->format('d/m/Y H:i') }}</span>
                            </div>
                        </div>
                        <div class="flex space-x-2 ml-4">
                            <form action="{{ route('links.restore', $link) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="px-3 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                                    <i class="fas fa-undo"></i>
                                </button>
                            </form>
                            <form action="{{ route('links.forceDelete', $link) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer définitivement ce lien ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                                    <i class="fas fa-times"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
