<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('price_cents'); // store in cents to avoid float
            $table->text('description')->nullable();
            $table->string('image_url')->nullable();
            $table->string('type', 20)->default('coffee');
            $table->timestamps();
        });

        // Add PostgreSQL CHECK constraints
        DB::statement("ALTER TABLE products ADD CONSTRAINT products_price_cents_check CHECK (price_cents >= 0)");
        DB::statement("ALTER TABLE products ADD CONSTRAINT products_type_check CHECK (type in ('coffee','donut','other'))");
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
