<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('business_id')
                ->constrained('businesses')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('invoice_number');

            $table->decimal('subtotal', 15, 2);

            $table->decimal('discount', 15, 2)
                ->default(0);

            $table->decimal('total', 15, 2);

            $table->string('payment_method')
                ->default('cash');

            $table->string('payment_status')
                ->default('paid');

            $table->decimal('paid_amount', 15, 2)
                ->default(0);

            $table->decimal('change_amount', 15, 2)
                ->default(0);

            $table->text('notes')
                ->nullable();

            $table->timestamps();

            $table->unique([
                'business_id',
                'invoice_number',
            ]);

            $table->index([
                'business_id',
                'created_at',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};