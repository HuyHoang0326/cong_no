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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->integer('customer_id');
            $table->string('receiver_name');
            $table->date('sale_date');
            $table->string('invoicer');
            $table->date('delivery_date')->nullable();
            $table->integer('debt_id')->nullable();
            $table->string('document_delivered');
            $table->integer('shipping_cost');
            $table->integer('sale_price_invoices')->nullable();
            $table->integer('price');
            $table->integer('is_paid')->nullable();
            $table->integer('status');
            $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
