<!DOCTYPE html>
<html>
<head>
    <title>Modifier Catégorie</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-lg mx-auto bg-white p-8 rounded-lg shadow">
        <h1 class="text-2xl font-bold mb-6">Modifier la catégorie</h1>
        <form action="{{ route('categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Nom</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" class="w-full px-4 py-2 border rounded-lg">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Description</label>
                <textarea name="description" class="w-full px-4 py-2 border rounded-lg">{{ old('description', $category->description) }}</textarea>
            </div>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg">Enregistrer</button>
            <a href="{{ route('categories.index') }}" class="text-gray-500 ml-4">Annuler</a>
        </form>
    </div>
</body>
</html>