<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use Stripe\Stripe;
use Stripe\Charge;


class PaymentController extends Controller
{
    // 1. Afficher la page de paiement
    public function checkout(Order $order)
    {
        // Vérifier que la commande appartient à l'utilisateur connecté
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        return view('payment.checkout', compact('order'));
    }

    // 2. Traiter le paiement
   public function pay(Request $request, Order $order)
{
    // 1. La commande doit appartenir à l'utilisateur connecté
    if ($order->user_id !== Auth::id()) {
        abort(403);
    }
    
    Stripe::setApiKey(env('STRIPE_SECRET'));

    try {
        $paymentIntent = \Stripe\PaymentIntent::create([
            'amount' => $order->total_price * 100,
            'currency' => 'mad',
            'payment_method' => $request->payment_method,
            'confirm' => true,
            'automatic_payment_methods' => [
                'enabled' => true,
                'allow_redirects' => 'never',
            ],
        ]);

        $order->update(['status' => 'paid']);
        return redirect()->route('orders.show', $order->id)->with('success', 'Paiement réussi !');
    } catch (\Exception $e) {
        return back()->with('error', 'Erreur de paiement : ' . $e->getMessage());
    }
}
}

