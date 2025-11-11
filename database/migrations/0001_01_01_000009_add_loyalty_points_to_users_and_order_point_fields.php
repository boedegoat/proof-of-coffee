<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('loyalty_points')->default(0)->after('remember_token');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->integer('eligible_subtotal_cents')->default(0)->after('subtotal_cents');
            $table->unsignedBigInteger('points_spent')->default(0)->after('total_cents');
            $table->unsignedBigInteger('points_earned')->default(0)->after('points_spent');
            $table->timestamp('points_awarded_at')->nullable()->after('points_earned');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['eligible_subtotal_cents', 'points_spent', 'points_earned', 'points_awarded_at']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('loyalty_points');
        });
    }
};

