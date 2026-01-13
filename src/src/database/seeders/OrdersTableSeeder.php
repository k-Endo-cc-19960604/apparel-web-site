<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\User;

class OrdersTableSeeder extends Seeder
{
    public function run(): void
    {
        $user1 = User::where('email', 'zaniya@example.com')->first();
        $user2 = User::where('email', 'alice@example.com')->first();
        $user3 = User::where('email', 'bob@example.com')->first();

        
        Order::firstOrCreate([
            'user_id' => $user1->id,
            'total_price' => 4000,
            'status' => 0, 
        ]);

        Order::firstOrCreate([
            'user_id' => $user2->id,
            'total_price' => 7000,
            'status' => 1, 
        ]);

        Order::firstOrCreate([
            'user_id' => $user3->id,
            'total_price' => 15000,
            'status' => 0, 
        ]);
    }
}
