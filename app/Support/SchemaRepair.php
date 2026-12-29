<?php

namespace App\Support;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SchemaRepair
{
    private static bool $rolesChecked = false;
    private static bool $paymentsChecked = false;

    public static function ensureUserRoleColumn(): void
    {
        if (self::$rolesChecked) {
            return;
        }
        self::$rolesChecked = true;

        try {
            if (DB::getDriverName() === 'mysql' && Schema::hasColumn('users', 'role')) {
                DB::statement("ALTER TABLE users MODIFY COLUMN role VARCHAR(50) NOT NULL DEFAULT 'customer'");
            }
        } catch (\Throwable) {
            // Ignore if DB connection is unavailable or already compatible
        }
    }

    public static function ensurePaymentColumns(): void
    {
        if (self::$paymentsChecked) {
            return;
        }
        self::$paymentsChecked = true;

        try {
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
        } catch (\Throwable) {
            // Ignore if already altered or non-MySQL driver
        }
    }

    public static function ensureDefaultCategories(): void
    {
        try {
            if (\App\Models\Category::count() === 0) {
                foreach ([
                    ['name' => 'Quranic Ayat', 'language' => 'Arabic', 'is_active' => true],
                    ['name' => 'Names Calligraphy', 'language' => 'Arabic', 'is_active' => true],
                    ['name' => 'Urdu Poetry', 'language' => 'Urdu', 'is_active' => true],
                    ['name' => 'English Calligraphy', 'language' => 'English', 'is_active' => true],
                    ['name' => 'Custom Pieces', 'language' => 'Mixed', 'is_active' => true],
                ] as $cat) {
                    \App\Models\Category::firstOrCreate(['name' => $cat['name']], $cat);
                }
            }
        } catch (\Throwable) {
            // Ignore if DB offline
        }
    }
}
