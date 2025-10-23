<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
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
            $table->check("pickup_option in ('asap','later_today','tomorrow')");
            $table->check("status in ('received','processed','completed')");
            $table->check("subtotal_cents >= 0");
            $table->check("total_cents >= 0");
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
