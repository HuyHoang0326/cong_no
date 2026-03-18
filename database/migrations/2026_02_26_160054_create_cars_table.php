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
        Schema::create('cars', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('name');
            $table->string('brand_id');
            $table->string('engine_number');
            $table->string('chassis_number');
            $table->string('payload');
            $table->string('supplier');
            $table->integer('buy_price');
            $table->integer('buy_shipping_cost');
            $table->date('buy_date');
            $table->date('stock_in_date');
            $table->string('warehouse_id');
            $table->string('document_in_stock');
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
        Schema::dropIfExists('cars');
    }
};
