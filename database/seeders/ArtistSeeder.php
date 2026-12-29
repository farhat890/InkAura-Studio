<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ArtworkSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('artworks')->delete();

        DB::table('artworks')->insert([
            [
                'title' => 'Ayaatul Kursi Masterpiece',
                'description' => 'Handcrafted Khat-e-Sulus Arabic calligraphy in luminous gold ink on a deep emerald canvas.',
                'price' => 250.00,
                'status' => 'approved',
                'language' => 'arabic',
                'category_id' => null,
                'image_url' => 'images/artworks/ayat-kursi.jpeg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Ali Name Bespoke Calligraphy',
                'description' => 'Personalized luxury calligraphy designed to match your exact name and color preferences.',
                'price' => 180.00,
                'status' => 'approved',
                'language' => 'urdu',
                'category_id' => null,
                'image_url' => 'images/artworks/ali-name.jpeg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Royal Bismillah Canvas',
                'description' => 'Timeless traditional Islamic art featuring intricate gold leaf details and deep black framing.',
                'price' => 210.00,
                'status' => 'approved',
                'language' => 'arabic',
                'category_id' => null,
                'image_url' => 'images/artworks/bismillah.jpeg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}