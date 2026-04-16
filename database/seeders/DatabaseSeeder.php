<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Elru Admin', 'email' => 'admin@gsupply.com', 'role' => 'admin'],
            ['name' => 'Manager G-Supply', 'email' => 'manager@gsupply.com', 'role' => 'admin'],
            ['name' => 'Kasir 1', 'email' => 'kasir1@gsupply.com', 'role' => 'kasir'],
            ['name' => 'Kasir 2', 'email' => 'kasir2@gsupply.com', 'role' => 'kasir'],
            ['name' => 'Kasir 3', 'email' => 'kasir3@gsupply.com', 'role' => 'kasir'],
        ];

        foreach ($users as $u) {
            User::create([
                'name' => $u['name'],
                'email' => $u['email'],
                'password' => Hash::make('password'),
                'role' => $u['role']
            ]);
        }

        DB::table('customers')->insertOrIgnore([
            ['id' => 1, 'name' => 'Pelanggan Umum', 'phone' => null, 'created_at' => now()], 
            ['id' => 2, 'name' => 'Budi Santoso', 'phone' => '083811432036', 'created_at' => now()],
            ['id' => 3, 'name' => 'Ani Wijaya', 'phone' => '083891651013', 'created_at' => now()],
        ]);

        $products = [
            ['name' => 'Ice Cream Walls', 'price' => 15000, 'stock' => 50, 'image' => '/products/1.jpg'],
            ['name' => 'Kopi Kapal Api', 'price' => 15000, 'stock' => 100, 'image' => '/products/2.jpg'],
            ['name' => 'Indomie Goreng', 'price' => 3500, 'stock' => 500, 'image' => '/products/4.jpg'],
            ['name' => 'Aqua 600ml', 'price' => 4000, 'stock' => 200, 'image' => '/products/3.jpg'],
            ['name' => 'Chitato Sapi Panggang', 'price' => 11000, 'stock' => 50, 'image' => '/products/5.jpg'],
        ];

        foreach ($products as $p) {
            Product::create($p);
        }

        $kasirs = User::where('role', 'kasir')->get();
        $allProducts = Product::all();

        for ($i = 0; $i < 20; $i++) {
            $randomDate = Carbon::now()->subDays(rand(0, 30))->subHours(rand(0, 24));
            
            $transaction = Transaction::create([
                'user_id' => $kasirs->random()->id,
                'customer_id' => rand(1, 3),
                'total_amount' => 0,
                'points_used' => 0,
                'points_earned' => 0,
                'grand_total' => 0,
                'cash_provided' => 0,
                'change_amount' => 0,
                'created_at' => $randomDate,
                'updated_at' => $randomDate,
            ]);

            $total = 0;
            $items = $allProducts->random(rand(1, 4));

            foreach ($items as $item) {
                $qty = rand(1, 5);
                $subtotal = $item->price * $qty;

                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $item->id,
                    'quantity' => $qty,
                    'price_at_time' => $item->price,
                    'subtotal' => $subtotal,
                    'created_at' => $randomDate,
                ]);

                $total += $subtotal;
            }
            $pointsEarned = (int)($total * 0.01);
            $cashProvided = ceil($total / 10000) * 10000;
            if ($cashProvided < $total) $cashProvided += 10000;

            $transaction->update([
                'total_amount' => $total,
                'grand_total' => $total,
                'points_earned' => $pointsEarned,
                'cash_provided' => $cashProvided,
                'change_amount' => $cashProvided - $total
            ]);
        }
    }
}