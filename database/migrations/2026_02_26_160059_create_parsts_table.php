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
        Schema::create('parsts', function (Blueprint $table) {

            $table->string('id')->primary();
            $table->string('name');
            $table->integer('parst_category_id');
            $table->string('item_condition');
            $table->string('supplier');
            $table->integer('quantity');
            $table->integer('buy_price');
            $table->integer('buy_shipping_cost');
            $table->date('buy_date');
            $table->date('stock_in_date');
            $table->string('warehouse_id');
            $table->integer('sale_status');
            $table->date('sale_date')->nullable();
            $table->integer('sale_price');
            $table->integer('sale_price_invoices')->nullable();
            $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parsts');
    }
};
