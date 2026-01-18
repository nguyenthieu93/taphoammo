<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WalletSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $wallets = [];

        for ($i = 1; $i <= 5; $i++) {
            $wallets[] = [
                'user_id' => $i,
                'balance' => 0,
                'total_deposit' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('wallets')->insert($wallets);

        $this->command->info('✅ Đã tạo thành công 5 wallets cho 5 users!');
    }
}