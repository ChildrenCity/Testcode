<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * บัญชีผู้ใช้สำหรับทดสอบหน้า login (ใช้ในเครื่องตัวเองเท่านั้น)
 *
 *   อีเมล     : admin@example.com
 *   รหัสผ่าน  : password
 *
 * php artisan db:seed --class=UserSeeder
 * รันซ้ำได้: ใช้ updateOrCreate ตาม email จึงไม่เกิดบัญชีซ้ำ
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ไม่ต้อง Hash เอง: model User ตั้ง 'password' => 'hashed' ไว้ จะเข้ารหัสให้ตอนบันทึก
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin', 'password' => 'password'],
        );
    }
}
