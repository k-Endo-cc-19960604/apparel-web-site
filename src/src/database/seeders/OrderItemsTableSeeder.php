<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\OrderItem;
use App\Models\Order;
use App\Models\Product;

class OrderItemsTableSeeder extends Seeder
{
    public function run(): void
    {
        $order1 = Order::first();
        $order2 = Order::find(2);
        $order3 = Order::find(3);

        $tshirt = Product::where('name', 'ベーシックTシャツ')->first();
        $pants = Product::where('name', 'デニムパンツ')->first();
        $jacket = Product::where('name', 'レザージャケット')->first();

        OrderItem::firstOrCreate([
            'order_id' => $order1->id,
            'product_id' => $tshirt->id,
            'quantity' => 2,
            'price' => $tshirt->price,
        ]);

        OrderItem::firstOrCreate([
            'order_id' => $order2->id,
            'product_id' => $pants->id,
            'quantity' => 1,
            'price' => $pants->price,
        ]);

        OrderItem::firstOrCreate([
            'order_id' => $order3->id,
            'product_id' => $jacket->id,
            'quantity' => 1,
            'price' => $jacket->price,
        ]);
    }
}
