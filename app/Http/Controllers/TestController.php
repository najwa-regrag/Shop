<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Cart;
use App\Models\cartItems;
use App\Models\OrderItem;
use App\Models\Order;
use App\Models\User;

class TestController extends Controller
{
    // 1. Récupérer tous les produits
    public function allProducts()
    {
        $products = Product::all();
        return response()->json($products);
    }

    // 2. Récupérer un produit par son ID
    public function productById($id)
    {
        $product = Product::find($id);
        if (!$product) {
            return response()->json(['message' => 'Produit non trouvé'], 404);
        }
        return response()->json($product);
    }

    // 3. Récupérer la catégorie d'un produit
    public function productCategory($id)
    {
        $product = Product::find($id);
        if (!$product) {
            return response()->json(['message' => 'Produit non trouvé'], 404);
        }
        return response()->json($product->category);
    }

    // 4. Récupérer tous les produits d'une catégorie
    public function productsByCategory($categoryId)
    {
        $category = Category::find($categoryId);
        if (!$category) {
            return response()->json(['message' => 'Catégorie non trouvée'], 404);
        }
        return response()->json($category->products);
    }

    // 5. Récupérer le panier d'un utilisateur
    public function userCart($userId)
    {
        $user = User::find($userId);
        if (!$user) {
            return response()->json(['message' => 'Utilisateur non trouvé'], 404);
        }
        return response()->json($user->cart);
    }

    // 6. Récupérer les articles d'un panier
    public function cartItems($cartId)
    {
        $cart = Cart::find($cartId);
        if (!$cart) {
            return response()->json(['message' => 'Panier non trouvé'], 404);
        }
        return response()->json($cart->items);
    }

    // 7. Récupérer les commandes d'un utilisateur
    public function userOrders($userId)
    {
        $user = User::find($userId);
        if (!$user) {
            return response()->json(['message' => 'Utilisateur non trouvé'], 404);
        }
        return response()->json($user->orders);
    }

    public function cartTotal($id)
{
    $cart = Cart::find($id);
    if (!$cart) {
        return response()->json(['message' => 'Panier non trouvé'], 404);
    }
    return response()->json(['total' => $cart->getTotalPrice()]);
}
}