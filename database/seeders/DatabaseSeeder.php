<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    //use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        //Cree user
        $user = User::create([
            'name' => 'najwa',
            'email' => 'najwaregrag592@gmail.com',
            'password' => Hash::make('password'),
        ]);
        $user1 = User::create([
            'name' => 'najwa',
            'email' => 'najwa.regrag@etu.uae.ac.ma',
            'password' => Hash::make('najwa123'),
        ]);
        // cree category
        $cat1 = Category::create([
            'name' => 'Telephones',
            'description' => 'Smartphone et accessoires'
        ]);
        $cat2 = Category::create([
            'name' => 'Ordinateurs',
            'description' => 'Pc portables et fixes'
        ]);
        //cree products
        $p1 = Product::create([
            'category_id' => $cat1->id,
            'name' => 'iPhone 15',
            'description' => 'Dernier iPhone',
            'price' => 12000,
            'stock'=> 10,
        ]);
        $p2 = Product::create([
            'category_id' => $cat1->id,
            'name' => 'Sumsung S24',
            'description' => 'Galaxy S24',
            'price' => 9000,
            'stock'=> 15,
        ]);
        $p3 = Product::create([
            'category_id' => $cat2->id,
            'name' => 'MacBook Pro',
            'description' => 'MacBook M3',
            'price' => 20000,
            'stock'=> 5,
        ]);

        //cree un panier pour un user
        $cart = Cart::create([
            'user_id'=> $user->id
        ]);

        //Ajouter des articles au panier
        CartItem::create([
            'cart_id' => $cart->id,
            'product_id' => $p1->id,
            'quantity' => 5,
            'price' => $p1->price,
        ]);

        CartItem::create([
            'cart_id' => $cart->id,
            'product_id' => $p3->id,
            'quantity' => 1,
            'price' => $p3->price,
        ]);

        //cree une commande
        $order = Order::create([
            'user_id' => $user->id,
            'total_price' => 24000,
            'status' => 'pending',
            'address' => 'Larache,Maroc',
        ]);

        //Ajouter des articles a la commande

        OrderItem::create([
            'order_id'=> $order->id,
            'product_id'=> $p1->id,
            'quantity'=> 2,
            'price' => $p1->price,
        ]);
        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
        ]);
        
    }
}
