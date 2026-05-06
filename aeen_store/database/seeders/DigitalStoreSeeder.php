<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use TomatoPHP\FilamentCms\Models\Category;

class DigitalStoreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@aeen.com'],
            [
                'name' => 'Store Admin',
                'password' => Hash::make('password'),
            ]
        );
        
        $this->command->info('Admin user created (admin@aeen.com / password)');

        // Create Categories
        $categories = [
            'airtime' => 'Airtime & Top-Up',
            'giftcards' => 'Gift Cards',
            'esim' => 'eSIM Plans',
            'utility' => 'Utility Bills'
        ];

        foreach ($categories as $slug => $name) {
            Category::firstOrCreate(
                ['slug' => $slug],
                [
                    'name' => ['en' => $name],
                    'for' => 'product',
                    'type' => 'category',
                    'is_active' => true,
                ]
            );
        }
        
        $this->command->info('Categories seeded.');
    }
}
