<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commande #{{ $order->id }} - SHOP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-100 min-h-screen antialiased">

    <!-- Navbar simple -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <a href="{{ route('products.index') }}" class="text-xl font-bold text-blue-600">
                    <i class="fas fa-store"></i> SHOP
                </a>
                <a href="{{ route('orders.index') }}" class="text-gray-600 hover:text-blue-600">
                    <i class="fas fa-arrow-left"></i> Mes commandes
                </a>
            </div>
        </div>
    </nav>

    <!-- Contenu -->
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        
        <!-- En-tête de la commande -->
        <div class="bg-white rounded-xl shadow-sm p-6 mb-6 flex justify-between items-start">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Commande #{{ $order->id }}</h1>
                <p class="text-sm text-gray-500 mt-1">Passée le {{ $order->created_at->format('d/m/Y à H:i') }}</p>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-500">Statut</p>
                @if($order->status === 'pending')
                    <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-sm font-bold">En attente de paiement</span>
                @elseif($order->status === 'paid')
                    <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-bold">Payée</span>
                @else
                    <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm font-bold">{{ $order->status }}</span>
                @endif
            </div>
        </div>

        <!-- Détails des produits -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden mb-6">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-800">Produits commandés</h2>
            </div>
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-gray-600 text-sm uppercase tracking-wider">
                        <th class="px-6 py-4">Produit</th>
                        <th class="px-6 py-4">Prix unitaire</th>
                        <th class="px-6 py-4">Quantité</th>
                        <th class="px-6 py-4 text-right">Sous-total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($order->items as $item)
                    <tr>
                        <td class="px-6 py-4 font-medium text-gray-800">{{ $item->product->name ?? 'Produit supprimé' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ number_format($item->price, 2) }} DH</td>
                        <td class="px-6 py-4 text-sm text-gray-600">x{{ $item->quantity }}</td>
                        <td class="px-6 py-4 text-right font-bold text-gray-800">{{ number_format($item->price * $item->quantity, 2) }} DH</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-50">
                    <tr>
                        <td colspan="3" class="px-6 py-4 text-right font-bold text-gray-800">Total :</td>
                        <td class="px-6 py-4 text-right font-bold text-blue-600 text-lg">{{ number_format($order->total_price, 2) }} DH</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Adresse de livraison -->
        <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-2">Adresse de livraison</h2>
            <p class="text-gray-600">{{ $order->address }}</p>
        </div>

        <!-- Bouton de paiement (si la commande est en attente) -->
        @if($order->status === 'pending')
        <div class="text-center">
            <a href="{{ route('payment.checkout', $order->id) }}" 
            class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-lg shadow font-bold transition inline-block">
                <i class="fas fa-credit-card mr-2"></i> Payer maintenant
            </a>
        </div>
        @endif

    </div>

</body>
</html>