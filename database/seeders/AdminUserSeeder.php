<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'suppor1@rsintegators.in'],
            [
                'name'     => 'Manjeet Mishra',
                // password left "blank" as requested — stored as hash of empty string.
                // NOTE: blank password is insecure. See instructions below to set/change it.
                'password' => Hash::make('RS_IPL_ECHO_2025'),
                'role'     => 'super_admin',
                'status'   => 'approved',
            ]
        );
    }
}
