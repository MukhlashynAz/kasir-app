<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->string('payment_reference')
                ->nullable()
                ->after('payment_status');

            $table->timestamp('paid_at')
                ->nullable()
                ->after('payment_reference');

            $table->timestamp('payment_expires_at')
                ->nullable()
                ->after('paid_at');

            $table->index('payment_reference');
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropIndex([
                'transactions_payment_reference_index',
            ]);

            $table->dropColumn([
                'payment_reference',
                'paid_at',
                'payment_expires_at',
            ]);
        });
    }
};