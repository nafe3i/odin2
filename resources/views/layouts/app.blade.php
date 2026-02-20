<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Odin') - Gestion de Ressources</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #fdfbf7; }
        .organic-card { border-radius: 30px; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .organic-card:hover { transform: translateY(-5px); box-shadow: 0 20px 40px -15px rgba(0,0,0,0.05); }
        .tag-pill { border-radius: 12px; }
    </style>
</head>
<body class="text-stone-800 antialiased">

    <!-- Navigation -->
    <nav class="bg-white border-b border-stone-200 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-8">
                    <a href="{{ route('dashboard') }}" class="text-2xl font-bold text-orange-600">
                        <i class="fas fa-bookmark mr-2"></i>Odin
                    </a>
                    @auth
                        <div class="hidden md:flex items-center space-x-6">
                            <a href="{{ route('links.index') }}" class="text-stone-600 hover:text-orange-600 transition">
                                <i class="fas fa-link mr-1"></i>Liens
                            </a>
                            <a href="{{ route('categorie.index') }}" class="text-stone-600 hover:text-orange-600 transition">
                                <i class="fas fa-folder mr-1"></i>Catégories
                            </a>
                            <a href="{{ route('tag.index') }}" class="text-stone-600 hover:text-orange-600 transition">
                                <i class="fas fa-tag mr-1"></i>Tags
                            </a>
                            <a href="{{ route('favorites.index') }}" class="text-stone-600 hover:text-orange-600 transition">
                                <i class="fas fa-heart mr-1"></i>Favoris
                            </a>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('links.deleted') }}" class="text-stone-600 hover:text-orange-600 transition">
                                    <i class="fas fa-trash mr-1"></i>Corbeille
                                </a>
                                <a href="{{ route('activity.logs') }}" class="text-stone-600 hover:text-orange-600 transition">
                                    <i class="fas fa-history mr-1"></i>Activités
                                </a>
                            @endif
                        </div>
                    @endauth
                </div>
                
                @auth
                    <div class="flex items-center space-x-4">
                        <span class="text-sm text-stone-600">
                            <i class="fas fa-user-circle mr-1"></i>{{ auth()->user()->name }}
                            @if(auth()->user()->isAdmin())
                                <span class="ml-2 px-2 py-1 bg-orange-100 text-orange-800 text-xs rounded-full">Admin</span>
                            @elseif(auth()->user()->isEditor())
                                <span class="ml-2 px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">Editor</span>
                            @else
                                <span class="ml-2 px-2 py-1 bg-gray-100 text-gray-800 text-xs rounded-full">Viewer</span>
                            @endif
                        </span>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-stone-500 hover:text-red-600 transition">
                                <i class="fas fa-sign-out-alt"></i>
                            </button>
                        </form>
                    </div>
                @else
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('login') }}" class="text-stone-600 hover:text-orange-600 transition">Connexion</a>
                        <a href="{{ route('register') }}" class="px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition">Inscription</a>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-stone-100 border-t border-stone-200 mt-16">
        <div class="max-w-6xl mx-auto px-6 py-8">
            <div class="text-center text-stone-500 text-sm">
                <p>&copy; 2026 Odin - Plateforme de Gestion de Ressources</p>
            </div>
        </div>
    </footer>

</body>
</html>
