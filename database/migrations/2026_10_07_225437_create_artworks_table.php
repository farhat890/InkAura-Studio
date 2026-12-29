<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artworks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('artist_id')->nullable()->constrained('artist_profiles')->onDelete('cascade');
            $table->foreignId('category_id')->nullable()->constrained('categories')->onDelete('set null');
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('language', ['arabic', 'urdu', 'english', 'mixed']);
            $table->string('script')->nullable();
            $table->string('style')->nullable();
            $table->decimal('price', 10, 2);
            $table->string('image_url');
            $table->string('material')->nullable();
            $table->string('size')->nullable();
            $table->string('ink_color')->nullable();
            $table->string('background_color')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->boolean('is_featured')->default(false);
            $table->integer('views')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artworks');
    }
};