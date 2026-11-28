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
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->dateTime('purchase_date');
            $table->tinyInteger('purchasable_type')->nullable();// mapped in Service provider
            $table->unsignedBigInteger('purchasable_id')->nullable();
            $table->string('code')->nullable();
            $table->tinyInteger('status')->default(0);
            $table->decimal('sub_total', 10, 2)->nullable();// PRICE
            $table->decimal('discount', 10, 2)->nullable();
            $table->foreignId('coupon_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('coupon_code')->nullable();
            $table->decimal('taxable_amount', 10, 2)->nullable();// subtotal - discount
            $table->decimal('tax_amount', 10, 2)->nullable();// the tax amount ( like 15% of the subtotal)
            $table->decimal('tax_rate', 5, 2)->nullable();// the tax rate ( like 15%)
            $table->decimal('commission_rate', 5, 2)->nullable();// app commission rate ( like 10%)
            $table->decimal('commission_amount', 10, 2)->nullable();// app commission amount
            $table->decimal('provider_net_amount', 10, 2)->nullable();// provider net amount ( like 85% of the subtotal)
            $table->decimal('total_amount', 10, 2)->nullable();//final total that will be paid by the user
            $table->tinyInteger('via')->comment('1: Wallet, 2: visa, 3: cash');
            $table->dateTime('refund_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchases');
    }
};
