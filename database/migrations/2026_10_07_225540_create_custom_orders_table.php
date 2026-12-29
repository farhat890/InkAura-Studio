<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('custom_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('target_artist_id')->nullable()->constrained('artist_profiles')->onDelete('set null');
            $table->text('reference_text')->nullable();
            $table->string('reference_image')->nullable();
            $table->enum('language', ['arabic', 'urdu', 'english', 'mixed'])->nullable();
            $table->string('script')->nullable();
            $table->string('style')->nullable();
            $table->string('material')->nullable();
            $table->string('size')->nullable();
            $table->string('ink_color')->nullable();
            $table->string('background_color')->nullable();
            $table->text('special_instructions')->nullable();
            $table->enum('status', ['pending', 'accepted', 'rejected', 'in_progress', 'completed', 'cancelled'])->default('pending');
            $table->decimal('total_price', 10, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('custom_orders');
    }
};