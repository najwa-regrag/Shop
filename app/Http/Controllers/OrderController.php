<?php

namespace App\Http\Controllers; 

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\Cart;
use App\Models\OrderItem;


class OrderController extends Controller
{
    public function store(Request $request)
{
    $cart = Cart::where('user_id', Auth::id())->first();
    if (!$cart || $cart->items->isEmpty()) {
        return redirect()->back()->with('error', 'Votre panier est vide.');
    }

    // Créer la commande
    $order = Order::create([
        'user_id' => Auth::id(),
        'total_price' => $cart->getTotalPrice(),
        'status' => 'pending',
        'address' => $request->address, // Adresse de livraison
    ]);

    // Copier les articles
    foreach ($cart->items as $item) {
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $item->product_id,
            'quantity' => $item->quantity,
            'price' => $item->price,
        ]);
    }

    // Vider le panier
    $cart->items()->delete();

    return redirect()->route('orders.show', $order->id)->with('success', 'Commande passée avec succès !');
}

    public function index()
    {
    $orders = Order::where('user_id', Auth::id())->latest()->get();
    return view('orders.index', compact('orders'));
       
    }
    public function show(Order $order)
{
    // Vérifier que la commande appartient à l'utilisateur connecté
    if ($order->user_id !== Auth::id()) {
        abort(403);
    }
    return view('orders.show', compact('order'));
}
}