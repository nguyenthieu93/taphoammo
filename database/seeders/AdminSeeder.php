<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::create([
            'name' => 'Nguyen Thieu',
            'email' => 'nguyenthieu9076@gmail.com',
            'password' => Hash::make('password123'), // Đổi mật khẩu này thành mật khẩu bạn muốn
            'avatar' => null,
            'status' => true, // hoặc 1
        ]);

        $this->command->info('✅ Đã tạo thành công admin: nguyenthieu9076@gmail.com');
    }
}