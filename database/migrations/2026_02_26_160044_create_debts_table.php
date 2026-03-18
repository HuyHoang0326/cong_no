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
        Schema::create('debts', function (Blueprint $table) {
            $table->id();
            $table->integer('invoices_id');
            $table->integer('customer_id');
            $table->integer('debt_amount');
            $table->date('debt_date');
            $table->date('debt_due_date')->nullable();
            $table->date('payment_date')->nullable();
            $table->integer('status');
            $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('debts');
    }
};
