<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;
use App\http\Controllers\CategoryController;
use App\http\Controllers\CartController;
use App\http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController as ControllersProductController;
use resources\views\categories\index;
use resources\views\categories\create;





 Route::get('/', function () {
//     return view('welcome');
 });



// Route::get('/test/products', [TestController::class, 'allProducts']);
// Route::get('/test/products/{id}', [TestController::class, 'productById']);
// Route::get('/test/products/{id}/category', [TestController::class, 'productCategory']);
// Route::get('/test/categories/{id}/products', [TestController::class, 'productsByCategory']);
// Route::get('/test/users/{id}/cart', [TestController::class, 'userCart']);
// Route::get('/test/carts/{id}/items', [TestController::class, 'cartItems']);
// Route::get('/test/users/{id}/orders', [TestController::class, 'userOrders']);
// Route::get('/test/carts/{id}/total', [TestController::class, 'cartTotal']);

Route::middleware(['auth','can:access-admin'])->group(function () {
    Route::resource('products', ProductController::class)->except(['index', 'show']);

    Route::get('/admin/users', function () {
        $users = \App\Models\User::all();
        return view('admin.users', compact('users'));
    })->name('admin.users');

    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store'); 
    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
});

Route::resource('products',ProductController::class)->only(['index', 'show']);

    
// Route pour les produits d'une catégorie spécifique
Route::get('/categories/{category}/products', [ProductController::class, 'byCategory'])->name('categories.products');

Route::middleware('auth')->group(function () {
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');// Liste des commandes

    // Routes pour le Panier
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::delete('/cart/remove/{item}', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::patch('/cart/update/{item}', [CartController::class, 'update'])->name('cart.update');



     Route::get('/payment/{order}', [PaymentController::class, 'checkout'])->name('payment.checkout');
    Route::post('/payment/{order}', [PaymentController::class, 'pay'])->name('payment.pay');

    Route::get('/account', [App\Http\Controllers\AccountController::class, 'index'])->name('account.index');
    Route::put('/account', [App\Http\Controllers\AccountController::class, 'update'])->name('account.update');
});

 Route::get('/login', function (){
    return view('auth.login');
    })->name('login');

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

// Afficher le formulaire d'inscription
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
// Enregistrer l'utilisateur
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// route pour l'autorisation Gate

Route::get('/admin', function () {
    return view('admin.dashboard');
})->middleware(['auth', 'can:access-admin'])->name('admin.dashboard');

