<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->foreignId('business_id')
                ->constrained('businesses')
                ->cascadeOnDelete();

            $table->foreignId('category_id')
                ->constrained('categories')
                ->cascadeOnDelete();

            $table->string('name');

            $table->string('sku')->nullable();

            $table->decimal('price', 15, 2);

            $table->decimal('cost_price', 15, 2)
                ->nullable();

            $table->integer('stock')
                ->default(0);

            $table->string('unit')
                ->default('pcs');

            $table->timestamps();

            $table->unique([
                'business_id',
                'sku',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};