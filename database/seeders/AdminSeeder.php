<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
 
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        
        User::factory()->create([
            "name"=> "Admin Admin",
            'isAdmin' => true,
            'password' => 'admin123',
            'email' => 'admin@gmail.com',
            'phone' => '1234567890'
        ]);
    }
}