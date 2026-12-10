<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} - SHOP</title>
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
        
        <!-- Breadcrumb -->
        <nav class="text-sm text-gray-500 mb-6">
            <a href="{{ route('products.index') }}" class="hover:text-orange-500">Accueil</a>
            <span class="mx-2">/</span>
            <a href="{{ route('categories.products', $product->category->id ?? 1) }}" class="hover:text-orange-500">{{ $product->category->name ?? 'Catégorie' }}</a>
            <span class="mx-2">/</span>
            <span class="text-gray-800 font-medium">{{ $product->name }}</span>
        </nav>

        <!-- Produit -->
        <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 p-8">
                
                <!-- Image -->
                <div class="flex items-center justify-center bg-gray-50 rounded-xl p-4">
                    <img src="{{ $product->image ?? 'https://via.placeholder.com/400' }}" alt="{{ $product->name }}" class="w-full max-w-sm object-contain rounded-lg">
                </div>

                <!-- Détails -->
                <div class="flex flex-col justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $product->name }}</h1>
                        
                        <div class="flex items-center gap-2 mb-4">
                            <span class="text-sm text-gray-500">Catégorie :</span>
                            <span class="px-3 py-1 bg-blue-100 text-blue-600 rounded-full text-xs font-semibold">
                                {{ $product->category->name ?? 'N/A' }}
                            </span>
                        </div>

                        <p class="text-gray-600 text-sm leading-relaxed mb-6">{{ $product->description }}</p>

                        <div class="text-3xl font-extrabold text-orange-500 mb-6">
                            {{ number_format($product->price, 2) }} DH
                        </div>
                    </div>

                    <!-- Ajouter au panier -->
                    <div class="border-t border-gray-200 pt-6">
                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="flex items-center gap-4">
                            @csrf
                            <div class="flex items-center border border-gray-300 rounded-lg">
                                <button type="button" onclick="decrement()" class="px-3 py-2 text-gray-500 hover:text-orange-500">-</button>
                                <input type="number" name="quantity" id="quantity" value="1" min="1" class="w-16 text-center border-none focus:outline-none">
                                <button type="button" onclick="increment()" class="px-3 py-2 text-gray-500 hover:text-orange-500">+</button>
                            </div>
                            <button type="submit" class="flex-1 bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 rounded-lg transition flex items-center justify-center gap-2">
                                <i class="fas fa-shopping-cart"></i> Ajouter au panier
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Retour -->
        <div class="mt-6">
            <a href="{{ route('products.index') }}" class="text-gray-500 hover:text-orange-500 font-medium">
                <i class="fas fa-arrow-left mr-1"></i> Retour à la liste des produits
            </a>
        </div>
    </div>

    <!-- Script -->
    <script>
        function increment() {
            const input = document.getElementById('quantity');
            input.value = parseInt(input.value) + 1;
        }
        function decrement() {
            const input = document.getElementById('quantity');
            if (parseInt(input.value) > 1) {
                input.value = parseInt(input.value) - 1;
            }
        }
    </script>

</body>
</html>