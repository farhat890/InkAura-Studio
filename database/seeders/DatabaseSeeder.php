<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ArtistProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin',
            'email' => 'admin@inkaura.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Create Primary Artist (You)
        $artistUser = User::create([
            'name' => 'Farhat Shabeer',
            'email' => 'farhat@inkaura.com',
            'password' => Hash::make('artist123'),
            'role' => 'artist',
        ]);

        ArtistProfile::create([
            'user_id' => $artistUser->id,
            'bio' => 'Primary calligraphy artist specializing in Khat-e-Sulus, Arabic, Urdu, and English calligraphy.',
            'approval_status' => 'approved',
            'commission_rate' => 0,
        ]);

        // Create Test Customer
        User::create([
            'name' => 'Test Customer',
            'email' => 'customer@inkaura.com',
            'password' => Hash::make('customer123'),
            'role' => 'customer',
        ]);

        // Call Artwork Seeder so products appear on the shop page
        $this->call([
            ArtworkSeeder::class,
        ]);

        $this->command->info('✅ Admin: admin@inkaura.com / admin123');
        $this->command->info('✅ Artist: farhat@inkaura.com / artist123');
        $this->command->info('✅ Customer: customer@inkaura.com / customer123');
        $this->command->info('✅ Artworks seeded successfully!');
    }
}