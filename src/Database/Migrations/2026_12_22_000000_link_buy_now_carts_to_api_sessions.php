<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Remember the selected checkout for each customer session and the basket behind each guest checkout.
     */
    public function up(): void
    {
        Schema::table('customer_api_sessions', function (Blueprint $table) {
            $table->unsignedInteger('buy_now_cart_id')->nullable();
            $table->foreign('buy_now_cart_id')->references('id')->on('cart')->nullOnDelete();
        });

        Schema::table('guest_cart_tokens', function (Blueprint $table) {
            $table->unsignedInteger('basket_id')->nullable();
            $table->foreign('basket_id')->references('id')->on('cart')->nullOnDelete();
        });
    }

    /**
     * Remove the checkout references without deleting carts or sessions.
     */
    public function down(): void
    {
        Schema::table('guest_cart_tokens', function (Blueprint $table) {
            $table->dropForeign(['basket_id']);
            $table->dropColumn('basket_id');
        });

        Schema::table('customer_api_sessions', function (Blueprint $table) {
            $table->dropForeign(['buy_now_cart_id']);
            $table->dropColumn('buy_now_cart_id');
        });
    }
};
