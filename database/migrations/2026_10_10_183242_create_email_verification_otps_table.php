
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('email_verification_otps', function (Blueprint $table) {
            $table->id();

            $table->string('email')->unique();

            // Store only the hashed OTP, never the plain code.
            $table->string('otp_hash');

            // OTP expires after a short period.
            $table->timestamp('expires_at');

            // Track failed attempts to prevent guessing.
            $table->unsignedTinyInteger('attempts')->default(0);

            // Track when a new code was most recently sent.
            $table->timestamp('last_sent_at')->nullable();

            $table->timestamps();

            $table->index('expires_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('email_verification_otps');
    }
};
