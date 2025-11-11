<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Add transaction_hash and drop unused columns if present
        if (! Schema::hasColumn('orders', 'transaction_hash')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('transaction_hash', 191)->nullable()->after('payment_method');
            });
        }

        if (Schema::hasColumn('orders', 'eligible_subtotal_cents')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropColumn('eligible_subtotal_cents');
            });
        }

        if (Schema::hasColumn('orders', 'points_awarded_at')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropColumn('points_awarded_at');
            });
        }
    }

    public function down(): void
    {
        // Recreate previously dropped columns and remove transaction_hash
        if (! Schema::hasColumn('orders', 'eligible_subtotal_cents')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->integer('eligible_subtotal_cents')->default(0)->after('subtotal_cents');
            });
        }

        if (! Schema::hasColumn('orders', 'points_awarded_at')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->timestamp('points_awarded_at')->nullable()->after('points_earned');
            });
        }

        if (Schema::hasColumn('orders', 'transaction_hash')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropColumn('transaction_hash');
            });
        }
    }
};
