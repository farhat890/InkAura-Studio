<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ink_aura_custom_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('design_text');
            $table->text('rendered_text')->nullable();
            $table->string('language', 80)->default('unspecified');
            $table->string('script', 100)->default('Thuluth / Khat-e-Sulus');
            $table->string('ink_color', 100);
            $table->string('background_color', 180);
            $table->string('material', 80)->default('canvas');
            $table->string('size', 80)->default('12 x 16 inches');
            $table->text('style')->nullable();
            $table->text('generated_image_url');
            $table->text('customer_notes')->nullable();
            $table->string('status', 30)->default('pending')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ink_aura_custom_orders');
    }
};
