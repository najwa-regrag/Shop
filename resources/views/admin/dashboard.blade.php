<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard -SHOP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-100 font-sans antialiased">

    <div class="flex h-screen bg-gray-100">
        
        <!-- 1. SIDEBAR (Menu 3la L'isar) -->
        <aside class="w-64 bg-slate-800 text-white flex flex-col">
            <div class="h-16 flex items-center justify-center border-b border-slate-700">
                <h1 class="text-xl font-bold text-blue-400"><i class="fas fa-store"></i>SHOP Admin</h1>
            </div>
            
            <nav class="flex-1 px-4 py-6 space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 bg-slate-700 text-white rounded-lg">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="{{ route('products.index') }}" class="flex items-center gap-3 px-4 py-3 text-slate-300 hover:bg-slate-700 hover:text-white rounded-lg transition">
                    <i class="fas fa-box"></i> Produits
                </a>
                <a href="{{ route('categories.index') }}" class="flex items-center gap-3 px-4 py-3 text-slate-300 hover:bg-slate-700 hover:text-white rounded-lg transition">
                    <i class="fas fa-tags"></i> Catégories
                </a>
                <a href="{{ route('orders.index') }}" class="flex items-center gap-3 px-4 py-3 text-slate-300 hover:bg-slate-700 hover:text-white rounded-lg transition">
                    <i class="fas fa-shopping-cart"></i> Commandes
                </a>
                <a href="{{ route('admin.users') }}" class="flex items-center gap-3 px-4 py-3 text-slate-300 hover:bg-slate-700 hover:text-white rounded-lg transition">
    <i class="fas fa-users"></i> Utilisateurs
</a>
            </nav>

            <div class="p-4 border-t border-slate-700">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition">
                        <i class="fas fa-sign-out-alt"></i> Déconnexion
                    </button>
                </form>
            </div>
        </aside>

        <!-- 2. MAIN CONTENT (L'khedma l'kbira) -->
        <main class="flex-1 flex flex-col overflow-hidden">
            
            <!-- Topbar (L'fo9) -->
            <header class="h-16 bg-white shadow-sm flex items-center justify-between px-6">
                <h2 class="text-xl font-semibold text-gray-800">Tableau de bord</h2>
                <div class="flex items-center gap-4">
                    <span class="text-sm text-gray-600">Bienvenue, <strong>{{ Auth::user()->name }}</strong></span>
                    <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                </div>
            </header>

            <!-- Contenu (L'khedma) -->
            <div class="flex-1 overflow-y-auto p-6">
                
                <!-- Cartes Statistiques -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <!-- Carte 1: Produits -->
                    <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-blue-500 flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Total Produits</p>
                            <h3 class="text-3xl font-bold text-gray-800">{{ \App\Models\Product::count() }}</h3>
                        </div>
                        <div class="w-12 h-12 bg-blue-100 text-blue-500 rounded-full flex items-center justify-center text-xl">
                            <i class="fas fa-box"></i>
                        </div>
                    </div>
                    
                    <!-- Carte 2: Commandes -->
                    <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-green-500 flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Commandes</p>
                            <h3 class="text-3xl font-bold text-gray-800">{{ \App\Models\Order::count() }}</h3>
                        </div>
                        <div class="w-12 h-12 bg-green-100 text-green-500 rounded-full flex items-center justify-center text-xl">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                    </div>
                    
                    <!-- Carte 3: Utilisateurs -->
                    <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-purple-500 flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Utilisateurs</p>
                            <h3 class="text-3xl font-bold text-gray-800">{{ \App\Models\User::count() }}</h3>
                        </div>
                        <div class="w-12 h-12 bg-purple-100 text-purple-500 rounded-full flex items-center justify-center text-xl">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>

                <!-- Bouton Ajouter Produit -->
                <div class="mb-6 flex justify-end">
                    <a href="{{ route('products.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg shadow transition flex items-center gap-2">
                        <i class="fas fa-plus"></i> Ajouter un Produit
                    </a>
                </div>

                <!-- Tableau des derniers produits -->
                <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-800">Derniers Produits</h3>
                        <a href="{{ route('products.index') }}" class="text-sm text-blue-600 hover:underline">Voir tout</a>
                    </div>
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 text-gray-600 text-sm uppercase tracking-wider">
                                <th class="px-6 py-4">ID</th>
                                <th class="px-6 py-4">Nom</th>
                                <th class="px-6 py-4">Prix</th>
                                <th class="px-6 py-4">Catégorie</th>
                                <th class="px-6 py-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach(\App\Models\Product::with('category')->latest()->take(5)->get() as $product)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-500">#{{ $product->id }}</td>
                                <td class="px-6 py-4 font-medium text-gray-800">{{ $product->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ number_format($product->price, 2) }} DH</td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-2 py-1 bg-blue-100 text-blue-600 rounded-full text-xs font-semibold">
                                        {{ $product->category->name ?? 'N/A' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right text-sm">
                                    <a href="{{ route('products.edit', $product) }}" class="text-blue-600 hover:text-blue-800 mx-1"><i class="fas fa-edit"></i></a>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer ce produit ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 mx-1"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </main>
    </div>

</body>
</html>