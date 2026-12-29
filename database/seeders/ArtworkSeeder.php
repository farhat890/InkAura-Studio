<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\ArtistProfile;
use App\Models\Artwork;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class ArtworkSeeder extends Seeder
{
    public function run(): void
    {
        // Find the official admin account
        $admin = User::where('role', 'admin')->first();

        if (!$admin) {
            $this->command->warn(
                'No admin account found. Artwork seeding skipped.'
            );
            return;
        }

        // Find or create the official studio artist profile
        $studio = ArtistProfile::firstOrCreate(
            ['user_id' => $admin->id],
            [
                'bio' => 'Official handmade calligraphy collection of InkAura Studio.',
                'approval_status' => 'approved',
                'commission_rate' => 0,
            ]
        );

        // Sample artwork data
        $artworks = [
            [
                'title' => 'Ayaatul Kursi Masterpiece',
                'description' => 'Handcrafted Khat-e-Sulus Arabic calligraphy in luminous gold ink on a deep emerald canvas.',
                'price' => 250.00,
                'language' => 'arabic',
                'category_id' => 1,
                'image_url' => 'images/artworks/ayat-kursi.jpeg',
            ],
            [
                'title' => 'Ali Name Bespoke Calligraphy',
                'description' => 'Personalized luxury calligraphy designed to match your exact name and color preferences.',
                'price' => 180.00,
                'language' => 'urdu',
                'category_id' => 5,
                'image_url' => 'images/artworks/ali-name.jpeg',
            ],
            [
                'title' => 'Royal Bismillah Canvas',
                'description' => 'Timeless traditional Islamic art featuring intricate gold leaf details and deep black framing.',
                'price' => 210.00,
                'language' => 'arabic',
                'category_id' => 2,
                'image_url' => 'images/artworks/bismillah.jpeg',
            ],
        ];

        foreach ($artworks as $data) {

            // Skip artworks whose category does not exist
            if (!Category::whereKey($data['category_id'])->exists()) {
                $this->command->warn(
                    "Category {$data['category_id']} not found. Skipping {$data['title']}."
                );
                continue;
            }

            // Do not overwrite or duplicate existing sample artwork
            if (Artwork::where('artist_id', $studio->id)
                ->where('title', $data['title'])
                ->exists()) {
                continue;
            }

            Artwork::create([
                'artist_id' => $studio->id,
                'category_id' => $data['category_id'],
                'title' => $data['title'],
                'description' => $data['description'],
                'price' => $data['price'],
                'language' => $data['language'],
                'image_url' => $data['image_url'],
                'status' => 'approved',
                'is_featured' => false,
            ]);
        }

        $this->command->info(
            'InkAura Studio sample artworks seeded successfully.'
        );
    }
}
