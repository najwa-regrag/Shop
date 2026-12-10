<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SHOP - Produits</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-white min-h-screen antialiased">

    <!-- Navbar Shein Style -->
    <nav class="bg-white shadow-sm sticky top-0 z-50 border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-4">
                <div class="flex items-center gap-4">
                    <button class="text-gray-600 text-xl"><i class="fas fa-bars"></i></button>
                    <a href="{{ route('products.index') }}" class="text-2xl font-extrabold text-black tracking-tighter">
                        SHOP<span class="text-orange-500">.</span>
                    </a>
                </div>
                <div class="flex-1 max-w-xl hidden md:block">
                    <form action="{{ route('products.index') }}" method="GET" class="relative">
                        <input type="text" name="search" placeholder="Rechercher..." 
                               class="w-full bg-gray-100 border border-gray-200 rounded-full py-2 pl-10 pr-4 focus:outline-none focus:ring-2 focus:ring-black transition text-sm">
                        <span class="absolute left-3 top-2.5 text-gray-400 text-sm"><i class="fas fa-search"></i></span>
                    </form>
                </div>
                <div class="flex items-center space-x-5">
                    @auth
                        <span class="text-sm font-medium text-gray-700 hidden lg:inline">{{ Auth::user()->name }}</span>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-sm text-gray-500 hover:text-black"><i class="far fa-user"></i></button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-600 hover:text-black"><i class="far fa-user"></i></a>
                    @endauth
                    <a href="{{ route('cart.index') }}" class="text-gray-600 hover:text-black relative">
                        <i class="fas fa-shopping-bag"></i>
                    </a>
                    <a href="{{ route('account.index') }}" class="flex items-center gap-2 text-gray-700 hover:text-orange-500 transition">
    <i class="far fa-user text-lg"></i>
    <span class="text-sm font-medium hidden lg:inline">Mon Compte</span>
</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Catégories (Filtres) -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 overflow-x-auto whitespace-nowrap">
        <div class="flex gap-6 text-sm text-gray-600">
            <a href="{{ route('products.index') }}" class="hover:text-black font-medium">Tous</a>
            @foreach(\App\Models\Category::all() as $cat)
                <a href="{{ route('categories.products', $cat->id) }}" class="hover:text-black">{{ $cat->name }}</a>
            @endforeach
        </div>
    </div>

    <!-- Grid des produits -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach($products as $product)
            <div class="group relative">
                <!-- Image -->
                <a href="{{ route('products.show', $product->id) }}" class="block overflow-hidden rounded-lg bg-gray-100">
                    <img src="{{ $product->image ?? 'https://via.placeholder.com/400' }}" 
     alt="{{ $product->name }}" 
     class="w-full h-48 md:h-56 object-cover group-hover:scale-105 transition duration-300">
                </a>
                
                <!-- Bouton panier (flottant) -->
                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="absolute bottom-2 right-2">
                    @csrf
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="bg-white rounded-full p-2 shadow-md hover:bg-gray-100 transition">
                        <i class="fas fa-shopping-cart text-gray-700"></i>
                    </button>
                </form>

                <!-- Détails -->
                <div class="mt-2">
                    <h3 class="text-sm font-medium text-gray-800 truncate">{{ $product->name }}</h3>
                    <p class="text-xs text-gray-500 mt-1">{{ $product->category->name ?? 'N/A' }}</p>
                    <div class="flex items-center justify-between mt-2">
                        <span class="text-lg font-bold text-black">{{ number_format($product->price, 2) }} DH</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Bouton Admin (si admin) -->
    @can('access-admin')
        <div class="fixed bottom-6 right-6">
            <a href="{{ route('products.create') }}" class="bg-black text-white px-6 py-3 rounded-full shadow-lg hover:bg-gray-800 transition flex items-center gap-2">
                <i class="fas fa-plus"></i> Ajouter
            </a>
        </div>
    @endcan

</body>
</html>