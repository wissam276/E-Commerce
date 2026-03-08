<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class usersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user = User::create([
            'username' => 'wissam',
            'email' => 'dcwd@gmail.com',
            'password' => bcrypt('mcioe')

        ]);

        $user->createToken('MrMdghmesh')->plainTextToken;
        User::factory()->count(5)->create();
    }
}
