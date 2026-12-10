<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Panier - SHOP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-100 min-h-screen antialiased">

    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <a href="{{ route('products.index') }}" class="text-xl font-bold text-orange-500">
                    <i class="fas fa-store"></i> SHOP
                </a>
                <div class="flex items-center gap-4">
                    <span class="text-sm font-medium text-gray-700">{{ Auth::user()->name ?? 'Client' }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-red-500 hover:text-red-700 text-sm">Déconnexion</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Contenu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Mon Panier</h1>

        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if($cart->items->isEmpty())
            <div class="bg-white p-8 rounded-xl shadow-sm text-center">
                <i class="fas fa-shopping-cart text-5xl text-gray-300 mb-4"></i>
                <p class="text-gray-500 text-lg">Votre panier est vide.</p>
                <a href="{{ route('products.index') }}" class="mt-4 inline-block bg-orange-500 text-white px-6 py-2 rounded-lg hover:bg-orange-600 transition">
                    Commencer mes achats
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Tableau des produits (2/3) -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 text-gray-600 text-sm uppercase tracking-wider">
                                    <th class="px-6 py-4">Produit</th>
                                    <th class="px-6 py-4">Prix</th>
                                    <th class="px-6 py-4">Quantité</th>
                                    <th class="px-6 py-4">Sous-total</th>
                                    <th class="px-6 py-4 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($cart->items as $item)
                                <tr>
                                    <td class="px-6 py-4 font-medium text-gray-800">{{ $item->product->name ?? 'Produit supprimé' }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ number_format($item->price, 2) }} DH</td>
                                    <td class="px-6 py-4">
                                        <!-- Formulaire de modification -->
                                        <form action="{{ route('cart.update', $item->id) }}" method="POST" class="flex items-center gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="w-16 px-2 py-1 border border-gray-300 rounded text-center">
                                            <button type="submit" class="text-blue-600 hover:text-blue-800 text-xs font-bold">Mettre à jour</button>
                                        </form>
                                    </td>
                                    <td class="px-6 py-4 font-bold text-gray-800">{{ number_format($item->quantity * $item->price, 2) }} DH</td>
                                    <td class="px-6 py-4 text-right">
                                        <!-- Formulaire de suppression -->
                            
                                        <button type="button" onclick="openDeleteModal(this)" data-id="{{ $item->id }}" class="text-red-500 hover:text-red-700">
                                             <i class="fas fa-trash"></i>
</button>
</button>
</button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Bouton Vider le panier -->
                    <div class="mt-4 flex justify-between">
                        <a href="{{ route('products.index') }}" class="text-orange-500 hover:underline font-medium"><i class="fas fa-arrow-left mr-1"></i> Continuer mes achats</a>
                        <form action="{{ route('cart.clear') }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm text-gray-500 hover:text-red-500 underline">Vider le panier</button>
                        </form>
                    </div>
                </div>

                <!-- Résumé de la commande (1/3) -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-xl shadow-sm p-6 sticky top-24">
                        <h2 class="text-lg font-bold text-gray-800 mb-4">Résumé de la commande</h2>
                        
                        <div class="flex justify-between mb-2 text-gray-600">
                            <span>Sous-total</span>
                            <span>{{ number_format($cart->getTotalPrice(), 2) }} DH</span>
                        </div>
                        <div class="flex justify-between mb-2 text-gray-600">
                            <span>Livraison</span>
                            <span class="text-green-500 font-medium">Gratuite</span>
                        </div>
                        <hr class="my-4 border-gray-200">
                        <div class="flex justify-between font-bold text-lg text-gray-800">
                            <span>Total</span>
                            <span class="text-orange-500">{{ number_format($cart->getTotalPrice(), 2) }} DH</span>
                        </div>

                        <!-- Formulaire de commande -->
                        <form action="{{ route('orders.store') }}" method="POST" class="mt-6">
                            @csrf
                            <div class="mb-4">
                                <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Adresse de livraison</label>
                                <input type="text" name="address" id="address" placeholder="Votre adresse..." 
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 bg-gray-50" required>
                            </div>
                            <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 rounded-lg transition duration-200">
                                Passer la commande
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    </div>
    <!-- Modal de confirmation de suppression -->
<div id="deleteModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-50">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm p-6 relative">
        
        <!-- Bouton Fermer (X) -->
        <button onclick="closeDeleteModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
            <i class="fas fa-times"></i>
        </button>

        <!-- Contenu -->
        <div class="text-center">
            <div class="w-16 h-16 bg-red-100 text-red-500 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-trash text-2xl"></i>
            </div>
            <h2 class="text-xl font-bold text-gray-800 mb-2">Vous êtes sûr de supprimer cet article ?</h2>
            <p class="text-gray-500 text-sm mb-6">Cette action est irréversible.</p>

            <!-- Boutons -->
            <div class="flex justify-center gap-4">
                <button onclick="closeDeleteModal()" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition">
                    Annuler
                </button>
                
                <!-- Formulaire de suppression -->
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-6 py-2 bg-red-500 hover:bg-red-600 text-white font-bold rounded-lg transition">
                        Effacer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
                    <script>
    function openDeleteModal(button) {
        const itemId = button.getAttribute('data-id');
        
        const modal = document.getElementById('deleteModal');
        const form = document.getElementById('deleteForm');
        
        form.action = "{{ route('cart.remove', ':id') }}".replace(':id', itemId);
        
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeDeleteModal() {
        const modal = document.getElementById('deleteModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    window.onclick = function(event) {
        const modal = document.getElementById('deleteModal');
        if (event.target === modal) {
            closeDeleteModal();
        }
    }
</script>
</body>
</html>