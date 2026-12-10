<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier le Produit - SHOP</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-100 min-h-screen antialiased">

    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <a href="{{ route('products.index') }}" class="text-xl font-bold text-blue-600">
                    <i class="fas fa-store"></i> SHOP
                </a>
                <a href="{{ route('products.index') }}" class="text-gray-600 hover:text-blue-600 text-sm">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
            </div>
        </div>
    </nav>

    <!-- Contenu -->
    <div class="max-w-2xl mx-auto px-4 py-10">
        
        <!-- Carte du formulaire -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            
            <!-- En-tête -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 p-6">
                <h1 class="text-2xl font-bold text-white">
                    <i class="fas fa-edit mr-2"></i> Modifier le Produit
                </h1>
                <p class="text-blue-100 text-sm mt-1">Produit : <strong>{{ $product->name }}</strong></p>
            </div>

            <!-- Formulaire -->
            <div class="p-8">
                @if ($errors->any())
                    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded text-sm">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('products.update', $product->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Nom -->
                    <div class="mb-5">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nom du produit</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-gray-50">
                        @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Description -->
                    <div class="mb-5">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea name="description" id="description" rows="4" 
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-gray-50">{{ old('description', $product->description) }}</textarea>
                    </div>

                    <!-- Prix -->
                    <div class="mb-5">
                        <label for="price" class="block text-sm font-medium text-gray-700 mb-2">Prix (en DH)</label>
                        <input type="number" step="0.01" name="price" id="price" value="{{ old('price', $product->price) }}" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-gray-50">
                        @error('price') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Catégorie -->
                    <div class="mb-6">
                        <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">Catégorie</label>
                        <select name="category_id" id="category_id" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-gray-50">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Boutons -->
                    <div class="flex items-center gap-4">
                        <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg transition duration-200 flex justify-center items-center">
                            <i class="fas fa-save mr-2"></i> Enregistrer
                        </button>
                        <a href="{{ route('products.index') }}" class="flex-1 text-center bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-3 rounded-lg transition duration-200">
                            Annuler
                        </a>
                    </div>
                </form>

                <!-- Formulaire de suppression  -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full bg-red-50 hover:bg-red-100 text-red-600 font-bold py-3 rounded-lg transition duration-200 flex justify-center items-center">
                            <i class="fas fa-trash mr-2"></i> Supprimer ce produit
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</body>
</html>