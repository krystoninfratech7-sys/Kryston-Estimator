<?php

namespace Database\Seeders;

use App\Models\MasterSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class KrystonSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator',
                'email' => 'admin@kryston.local',
                'password' => Hash::make('Admin@123'),
                'role' => 'admin',
                'is_active' => true,
                'must_change_password' => true,
            ]
        );

        User::firstOrCreate(
            ['username' => 'staff'],
            [
                'name' => 'Staff User',
                'email' => 'staff@kryston.local',
                'password' => Hash::make('Staff@123'),
                'role' => 'staff',
                'is_active' => true,
                'must_change_password' => true,
            ]
        );

        $seedPath = base_path('database/seeders/kryston_seed.json');
        if (file_exists($seedPath)) {
            $seed = json_decode(file_get_contents($seedPath), true);
            if (is_array($seed)) {
                foreach ($seed as $key => $value) {
                    MasterSetting::updateOrCreate(
                        ['setting_key' => $key],
                        ['value_json' => $value, 'updated_by' => $admin->id]
                    );
                }
            }
        }
    }
}
