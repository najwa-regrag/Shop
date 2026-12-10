<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une Catégorie -SHOP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-100 min-h-screen antialiased">

    <!-- Navbar -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <a href="{{ route('products.index') }}" class="text-xl font-bold text-orange-500">
                    <i class="fas fa-store"></i> SHOP
                </a>
                <a href="{{ route('categories.index') }}" class="text-gray-600 hover:text-orange-500 text-sm">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
            </div>
        </div>
    </nav>

    <!-- Contenu -->
    <div class="max-w-2xl mx-auto px-4 py-10">
        
        <!-- Carte -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            
            <!-- En-tête -->
            <div class="bg-gradient-to-r from-orange-500 to-red-500 p-6">
                <h1 class="text-2xl font-bold text-white">
                    <i class="fas fa-plus mr-2"></i> Ajouter une Catégorie
                </h1>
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

                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf

                    <!-- Nom -->
                    <div class="mb-5">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nom de la catégorie (obligatoire)</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition bg-gray-50"
                               placeholder="Ex: Vêtements, Électronique...">
                        @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Description -->
                    <div class="mb-5">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description (facultative)</label>
                        <textarea name="description" id="description" rows="4" 
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition bg-gray-50"
                                  placeholder="Décrivez la catégorie...">{{ old('description') }}</textarea>
                        @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Boutons -->
                    <div class="flex items-center gap-4">
                        <button type="submit" class="flex-1 bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 rounded-lg transition duration-200 flex justify-center items-center">
                            <i class="fas fa-save mr-2"></i> Enregistrer
                        </button>
                        <a href="{{ route('categories.index') }}" class="flex-1 text-center bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-3 rounded-lg transition duration-200">
                            Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>