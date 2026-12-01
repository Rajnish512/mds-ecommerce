<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Local development data. On the live server only StoreSeeder is run. */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@mds.test'],
            ['name' => 'Local Admin', 'password' => 'password'],
        );
        $admin->forceFill(['role' => 2])->save();

        $this->call(StoreSeeder::class);
    }
}
