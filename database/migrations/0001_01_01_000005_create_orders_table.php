<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('pickup_option', 20)->default('asap');
            $table->timestamp('pickup_at')->nullable();
            $table->string('status', 20)->default('received');
            $table->integer('subtotal_cents');
            $table->integer('total_cents');
            $table->timestamps();
        });

        // Add PostgreSQL CHECK constraints
        DB::statement("ALTER TABLE orders ADD CONSTRAINT orders_pickup_option_check CHECK (pickup_option in ('asap','later_today','tomorrow'))");
        DB::statement("ALTER TABLE orders ADD CONSTRAINT orders_status_check CHECK (status in ('received','processed','completed'))");
        DB::statement("ALTER TABLE orders ADD CONSTRAINT orders_subtotal_cents_check CHECK (subtotal_cents >= 0)");
        DB::statement("ALTER TABLE orders ADD CONSTRAINT orders_total_cents_check CHECK (total_cents >= 0)");
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
