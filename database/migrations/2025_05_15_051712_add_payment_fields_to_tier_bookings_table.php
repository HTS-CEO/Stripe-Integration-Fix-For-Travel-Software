<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('tier_bookings', function (Blueprint $table) {
            $table->integer('quantity')->default(1)->after('package_price');
            $table->decimal('total_price', 10, 2)->nullable()->after('quantity');
            $table->string('transaction_id')->nullable()->after('card_last_four');
            $table->string('payment_gateway')->nullable()->after('transaction_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tier_bookings', function (Blueprint $table) {
            $table->dropColumn(['quantity', 'total_price', 'transaction_id', 'payment_gateway']);
        });
    }
};