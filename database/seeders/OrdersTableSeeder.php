<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\User;
use App\Models\Layanan;

class OrdersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pastikan ada user
        $user = User::first();
        if (!$user) {
            $user = User::create([
                'name' => 'User Dummy',
                'email' => 'user@example.com',
                'password' => bcrypt('password'),
            ]);
        }

        // Pastikan ada layanan
        $layanan = Layanan::first();
        if (!$layanan) {
            $layanan = Layanan::create([
                'nama' => 'Boosting Rank',
                'deskripsi' => 'Jasa boosting rank game online',
                'harga' => 150000,
            ]);
        }

        // Tambah orders dummy
        Order::create([
    'user_id'    => $user->id,
    'layanan_id' => $layanan->id,
    'status'     => 'pending',
    'total_harga'=> $layanan->harga, // isi dari harga layanan
]);

Order::create([
    'user_id'    => $user->id,
    'layanan_id' => $layanan->id,
    'status'     => 'done',
    'total_harga'=> $layanan->harga, // isi dari harga layanan
]);

    }
}
