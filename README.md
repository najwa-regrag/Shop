# SHOP – Application E-Commerce avec Laravel

Application E-commerce complète développée avec **Laravel 13** dans le cadre du module *Programmation Full Stack* (Université Abdelmalek Essaâdi – Faculté Polydisciplinaire de Larache).

Les clients peuvent consulter les produits, remplir un panier, passer commande et payer en ligne avec **Stripe** (mode test). Les administrateurs disposent d'un espace dédié pour gérer les produits, les catégories et les utilisateurs.

## Fonctionnalités

- **Authentification** : inscription, connexion, déconnexion (Sessions pour le Web, Sanctum pour l'API)
- **Rôles** : Admin et Client, gérés avec une Gate (`access-admin`) et une Policy (`ProductPolicy`)
- **Produits et catégories** : CRUD complet, validation serveur, upload d'images
- **Panier** : ajouter, modifier la quantité, supprimer, vider
- **Commandes** : création depuis le panier, suivi du statut (`pending` → `paid`)
- **Paiement** : Stripe (PaymentIntent, mode test)
- **Mon compte** : modification des informations personnelles et du mot de passe
- **Dashboard Admin** : statistiques et gestion
- **API** : inscription, connexion et déconnexion avec token Sanctum

## Sécurité

Protection CSRF, échappement Blade contre le XSS, mots de passe hachés (Bcrypt), Rate Limiting (`throttle:5,1`) sur la connexion et l'inscription, requêtes préparées via Eloquent.

## Technologies

| Technologie | Rôle |
|---|---|
| Laravel 13 (PHP 8.3+) | Framework (MVC) |
| MySQL / SQLite | Base de données |
| Tailwind CSS | Design |
| Stripe | Paiement en ligne |
| Laravel Sanctum | Authentification API |

## Installation

```bash
git clone https://github.com/najwa-regrag/Shop.git
cd Shop

composer install
npm install && npm run build

cp .env.example .env
php artisan key:generate
```

Configurer la base de données dans `.env` (SQLite par défaut, ou MySQL), puis ajouter les clés Stripe de test :

```env
STRIPE_KEY=pk_test_...
STRIPE_SECRET=sk_test_...
```

Ensuite :

```bash
php artisan migrate --seed     # tables + catégories et produits de démonstration
php artisan storage:link       # accès public aux images uploadées
php artisan serve
```

L'application est disponible sur `http://127.0.0.1:8000`.

## Compte administrateur

Le rôle est stocké dans la colonne `role` de la table `users`. Pour créer un administrateur, inscrivez-vous puis passez le rôle à `admin` :

```bash
php artisan tinker
>>> App\Models\User::where('email', 'votre@email.com')->update(['role' => 'admin']);
```

## Paiement de test

Utiliser la carte Stripe de test `4242 4242 4242 4242`, avec n'importe quelle date future et n'importe quel CVC à 3 chiffres.

## Auteur

**Najwa Regrag** (SMI0081/23) – Encadrée par Pr. KOUISSI Mohamed – Année universitaire 2026/2027
