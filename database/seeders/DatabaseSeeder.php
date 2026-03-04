<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Order;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with MLM structure and orders
     */
    public function run(): void
    {
        // Create root admin NPP
        $admin = User::create([
            'name' => 'Admin Distributor',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'npp_code' => 'ADMIN001',
            'parent_id' => null,
            'status' => 'active',
        ]);

        // Create second level distributors
        $npp1 = User::create([
            'name' => 'Nguyen Van A',
            'email' => 'npp1@example.com',
            'password' => bcrypt('password'),
            'npp_code' => 'NPP0001',
            'parent_id' => $admin->id,
            'status' => 'active',
        ]);

        $npp2 = User::create([
            'name' => 'Tran Thi B',
            'email' => 'npp2@example.com',
            'password' => bcrypt('password'),
            'npp_code' => 'NPP0002',
            'parent_id' => $admin->id,
            'status' => 'active',
        ]);

        // Create third level distributors (under NPP1)
        $npp1_1 = User::create([
            'name' => 'Le Van C',
            'email' => 'npp1-1@example.com',
            'password' => bcrypt('password'),
            'npp_code' => 'NPP0101',
            'parent_id' => $npp1->id,
            'status' => 'active',
        ]);

        $npp1_2 = User::create([
            'name' => 'Pham Thi D',
            'email' => 'npp1-2@example.com',
            'password' => bcrypt('password'),
            'npp_code' => 'NPP0102',
            'parent_id' => $npp1->id,
            'status' => 'active',
        ]);

        // Create orders for current month - NPP1 will be qualified
        // NPP1 personal revenue (5.5M total = qualifies)
        Order::create([
            'user_id' => $npp1->id,
            'order_code' => 'ORD-' . now()->format('Ym') . '-001',
            'total_amount' => 3000000,
            'status' => 'completed',
            'created_at' => now(),
        ]);

        Order::create([
            'user_id' => $npp1->id,
            'order_code' => 'ORD-' . now()->format('Ym') . '-002',
            'total_amount' => 2500000,
            'status' => 'completed',
            'created_at' => now(),
        ]);

        // NPP1_1 branch revenue (275M = qualifies)
        for ($i = 0; $i < 5; $i++) {
            Order::create([
                'user_id' => $npp1_1->id,
                'order_code' => 'ORD-' . now()->format('Ym') . '-' . sprintf('%03d', 100 + $i),
                'total_amount' => 55000000,
                'status' => 'completed',
                'created_at' => now(),
            ]);
        }

        // NPP1_2 branch revenue (270M = qualifies)
        for ($i = 0; $i < 6; $i++) {
            Order::create([
                'user_id' => $npp1_2->id,
                'order_code' => 'ORD-' . now()->format('Ym') . '-' . sprintf('%03d', 110 + $i),
                'total_amount' => 45000000,
                'status' => 'completed',
                'created_at' => now(),
            ]);
        }

        // NPP2 personal revenue (5.5M but not enough qualified branches)
        Order::create([
            'user_id' => $npp2->id,
            'order_code' => 'ORD-' . now()->format('Ym') . '-200',
            'total_amount' => 4000000,
            'status' => 'completed',
            'created_at' => now(),
        ]);

        Order::create([
            'user_id' => $npp2->id,
            'order_code' => 'ORD-' . now()->format('Ym') . '-201',
            'total_amount' => 1500000,
            'status' => 'completed',
            'created_at' => now(),
        ]);

        // Create orders for previous 2 months to meet 3-month history requirement
        $lastMonth = now()->subMonth();
        $twoMonthsAgo = now()->subMonths(2);

        // Last month data for NPP1 (personal)
        Order::create([
            'user_id' => $npp1->id,
            'order_code' => 'ORD-' . $lastMonth->format('Ym') . '-001',
            'total_amount' => 2800000,
            'status' => 'completed',
            'created_at' => $lastMonth,
        ]);

        Order::create([
            'user_id' => $npp1->id,
            'order_code' => 'ORD-' . $lastMonth->format('Ym') . '-002',
            'total_amount' => 2500000,
            'status' => 'completed',
            'created_at' => $lastMonth,
        ]);

        // Last month branches for NPP1
        for ($i = 0; $i < 5; $i++) {
            Order::create([
                'user_id' => $npp1_1->id,
                'order_code' => 'ORD-' . $lastMonth->format('Ym') . '-' . sprintf('%03d', 100 + $i),
                'total_amount' => 52000000,
                'status' => 'completed',
                'created_at' => $lastMonth,
            ]);
        }

        for ($i = 0; $i < 6; $i++) {
            Order::create([
                'user_id' => $npp1_2->id,
                'order_code' => 'ORD-' . $lastMonth->format('Ym') . '-' . sprintf('%03d', 110 + $i),
                'total_amount' => 44000000,
                'status' => 'completed',
                'created_at' => $lastMonth,
            ]);
        }

        // Two months ago data for NPP1
        Order::create([
            'user_id' => $npp1->id,
            'order_code' => 'ORD-' . $twoMonthsAgo->format('Ym') . '-001',
            'total_amount' => 2700000,
            'status' => 'completed',
            'created_at' => $twoMonthsAgo,
        ]);

        Order::create([
            'user_id' => $npp1->id,
            'order_code' => 'ORD-' . $twoMonthsAgo->format('Ym') . '-002',
            'total_amount' => 2400000,
            'status' => 'completed',
            'created_at' => $twoMonthsAgo,
        ]);

        // Two months ago branches for NPP1
        for ($i = 0; $i < 5; $i++) {
            Order::create([
                'user_id' => $npp1_1->id,
                'order_code' => 'ORD-' . $twoMonthsAgo->format('Ym') . '-' . sprintf('%03d', 100 + $i),
                'total_amount' => 51000000,
                'status' => 'completed',
                'created_at' => $twoMonthsAgo,
            ]);
        }

        for ($i = 0; $i < 6; $i++) {
            Order::create([
                'user_id' => $npp1_2->id,
                'order_code' => 'ORD-' . $twoMonthsAgo->format('Ym') . '-' . sprintf('%03d', 110 + $i),
                'total_amount' => 43000000,
                'status' => 'completed',
                'created_at' => $twoMonthsAgo,
            ]);
        }
    }
}
