<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        DB::statement("ALTER TABLE orders DROP CONSTRAINT IF EXISTS orders_pickup_option_check");
        DB::statement("ALTER TABLE orders ALTER COLUMN pickup_option SET DEFAULT 'now'");
        DB::statement("UPDATE orders SET pickup_option = 'now' WHERE pickup_option IN ('asap','later_today','tomorrow')");

        Schema::table('orders', function (Blueprint $table) {
            $table->string('pickup_label', 120)->nullable()->after('pickup_at');
            $table->string('crypto_asset', 10)->nullable()->after('transaction_hash');
            $table->string('network', 50)->nullable()->after('crypto_asset');
        });

        DB::statement("ALTER TABLE orders ADD CONSTRAINT orders_pickup_option_check CHECK (pickup_option in ('now','scheduled'))");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE orders DROP CONSTRAINT IF EXISTS orders_pickup_option_check");

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['pickup_label', 'crypto_asset', 'network']);
        });

        DB::statement("ALTER TABLE orders ALTER COLUMN pickup_option SET DEFAULT 'asap'");
        DB::statement("UPDATE orders SET pickup_option = 'asap' WHERE pickup_option IN ('now','scheduled')");
        DB::statement("ALTER TABLE orders ADD CONSTRAINT orders_pickup_option_check CHECK (pickup_option in ('asap','later_today','tomorrow'))");
    }
};
