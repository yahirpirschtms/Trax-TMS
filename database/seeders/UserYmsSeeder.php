<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserYmsSeeder extends Seeder
{
    public function run(): void
    {
        DB::connection('mysql_shared')->table('users_yms')->updateOrInsert(
            ['username' => 'admin', 'system' => 'MACROMIGRATION'],
            [
                'password' => Hash::make('admin123'),
                'roles' => 'admin',
                'permissions' => '*',
                'privileges' => '*',
                'system' => 'MACROMIGRATION',
            ]
        );
    }
}
