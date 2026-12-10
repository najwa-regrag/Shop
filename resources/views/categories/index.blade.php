<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Catégories - SHOP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-100 min-h-screen antialiased">

    <!-- Navbar Jumia Style -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20 gap-4">
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('products.index') }}" class="text-2xl font-extrabold text-orange-500 tracking-tighter">
                        SHOP <span class="text-gray-800 text-xl">★</span>
                    </a>
                </div>
                <div class="flex-1 max-w-2xl hidden md:block">
                    <form action="{{ route('products.index') }}" method="GET" class="relative">
                        <input type="text" name="search" placeholder="Rechercher un produit..." 
                               class="w-full bg-gray-100 border border-gray-200 rounded-full py-2.5 pl-12 pr-4 focus:outline-none focus:ring-2 focus:ring-orange-500 transition">
                        <span class="absolute left-4 top-2.5 text-gray-400"><i class="fas fa-search"></i></span>
                    </form>
                </div>
                <div class="flex items-center space-x-6">
                    @auth
                        <span class="text-sm font-medium text-gray-700">{{ Auth::user()->name }}</span>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-sm text-red-500 hover:text-red-700 font-medium">Déconnexion</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="flex items-center gap-2 text-gray-700 hover:text-orange-500 transition">
                            <i class="far fa-user text-lg"></i>
                            <span class="text-sm font-medium">Se connecter</span>
                        </a>
                    @endauth
                    <a href="{{ route('cart.index') }}" class="flex items-center gap-2 text-gray-700 hover:text-orange-500 transition relative">
                        <i class="fas fa-shopping-cart text-lg"></i>
                        <span class="text-sm font-medium hidden lg:inline">Panier</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Contenu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Liste des Catégories</h1>
            @can('access-admin')
                <a href="{{ route('categories.create') }}" class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-lg shadow transition flex items-center gap-2">
                    <i class="fas fa-plus"></i> Ajouter une Catégorie
                </a>
            @endcan
        </div>

        <!-- Message de succès -->
        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
                {{ session('success') }}
            </div>
        @endif

        <!-- Tableau des catégories -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-gray-600 text-sm uppercase tracking-wider">
                        <th class="px-6 py-4">ID</th>
                        <th class="px-6 py-4">Nom</th>
                        <th class="px-6 py-4">Description</th>
                        <th class="px-6 py-4 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($categories as $category)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-500">#{{ $category->id }}</td>
                        <td class="px-6 py-4 font-medium text-gray-800">{{ $category->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $category->description ?? 'N/A' }}</td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('categories.edit', $category->id) }}" class="text-blue-600 hover:text-blue-800 mx-2">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 mx-2">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>