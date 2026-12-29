<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('payments')) {
            if (DB::getDriverName() === 'mysql') {
                DB::statement("ALTER TABLE payments MODIFY COLUMN method VARCHAR(50) NOT NULL DEFAULT 'cod'");
            }

            Schema::table('payments', function (Blueprint $table) {
                if (!Schema::hasColumn('payments', 'sender_name')) {
                    $table->string('sender_name')->nullable()->after('transaction_id');
                }
                if (!Schema::hasColumn('payments', 'sender_account')) {
                    $table->string('sender_account')->nullable()->after('sender_name');
                }
            });
        }

        if (Schema::hasTable('orders') && DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE orders MODIFY COLUMN payment_status VARCHAR(50) NOT NULL DEFAULT 'pending'");
        }

        if (Schema::hasTable('users')) {
            if (DB::getDriverName() === 'mysql' && Schema::hasColumn('users', 'role')) {
                DB::statement("ALTER TABLE users MODIFY COLUMN role VARCHAR(50) NOT NULL DEFAULT 'customer'");
            }

            DB::table('users')
                ->whereRaw('LOWER(email) = ?', ['farhatshabir86@gmail.com'])
                ->update([
                    'role' => 'owner_artist',
                    'email_verified_at' => DB::raw('COALESCE(email_verified_at, NOW())'),
                ]);

            DB::table('users')
                ->whereRaw('LOWER(email) = ?', ['romfarcalliart@gmail.com'])
                ->update([
                    'role' => 'admin',
                    'email_verified_at' => DB::raw('COALESCE(email_verified_at, NOW())'),
                ]);

            $ownerUser = DB::table('users')
                ->whereRaw('LOWER(email) = ?', ['farhatshabir86@gmail.com'])
                ->first();

            if ($ownerUser && Schema::hasTable('artist_profiles')) {
                $profile = DB::table('artist_profiles')->where('user_id', $ownerUser->id)->first();
                if ($profile) {
                    DB::table('artist_profiles')->where('id', $profile->id)->update(['approval_status' => 'approved']);
                } else {
                    DB::table('artist_profiles')->insert([
                        'user_id' => $ownerUser->id,
                        'bio' => 'Official handmade calligraphy studio of InkAura Founder.',
                        'approval_status' => 'approved',
                        'commission_rate' => 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        // Keep data-safe schema without truncating payment methods or reverting roles.
    }
};
