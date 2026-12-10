<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiement - Commande #{{ $order->id }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://js.stripe.com/v3/"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-100 min-h-screen antialiased">

    <div class="max-w-lg mx-auto px-4 py-10">
        
        <!-- En-tête -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Paiement sécurisé</h1>
            <p class="text-gray-500 mt-2">Commande #{{ $order->id }} - Total : <strong>{{ number_format($order->total_price, 2) }} DH</strong></p>
        </div>

        <!-- Message d'erreur -->
        @if(session('error'))
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
                {{ session('error') }}
            </div>
        @endif

        <!-- Formulaire de paiement -->
        <div class="bg-white rounded-2xl shadow-xl p-8">
            <form action="{{ route('payment.pay', $order->id) }}" method="POST" id="payment-form">
                @csrf

                <!-- Champ de carte bancaire (Stripe) -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Informations de carte bancaire</label>
                    <div id="card-element" class="p-3 border border-gray-300 rounded-lg bg-gray-50"></div>
                    <div id="card-errors" class="text-red-500 text-sm mt-2"></div>
                </div>

                <button type="submit" id="submit-button"
                        class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-lg transition duration-200 flex justify-center items-center">
                    <i class="fas fa-lock mr-2"></i> Payer {{ number_format($order->total_price, 2) }} DH
                </button>
            </form>

            <div class="mt-6 text-center text-sm text-gray-500">
                <i class="fas fa-shield-alt text-green-500"></i> Paiement 100% sécurisé par Stripe
            </div>
        </div>

        <!-- Carte de test -->
        <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4 text-sm text-blue-700">
            <p class="font-bold mb-1"><i class="fas fa-info-circle"></i> Carte de test :</p>
            <p>Numéro : <strong>4242 4242 4242 4242</strong></p>
            <p>Date : N'importe quelle date future (ex: 12/25)</p>
            <p>CVC : N'importe quel 3 chiffres (ex: 123)</p>
        </div>

    </div>

    <!-- Script Stripe -->
    <script>
    var stripe = Stripe(@json(env('STRIPE_KEY')));
    var elements = stripe.elements();
    var card = elements.create('card');
    card.mount('#card-element');

    var form = document.getElementById('payment-form');
    form.addEventListener('submit', async function(event) {
        event.preventDefault();
        var {paymentMethod, error} = await stripe.createPaymentMethod({
            type: 'card',
            card: card,
        });

        if (error) {
            document.getElementById('card-errors').textContent = error.message;
        } else {
            var hiddenInput = document.createElement('input');
            hiddenInput.setAttribute('type', 'hidden');
            hiddenInput.setAttribute('name', 'payment_method');
            hiddenInput.setAttribute('value', paymentMethod.id);
            form.appendChild(hiddenInput);
            form.submit();
        }
    });
</script>

</body>
</html>