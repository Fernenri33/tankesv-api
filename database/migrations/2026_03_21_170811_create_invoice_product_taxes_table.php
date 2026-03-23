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
        Schema::create('invoice_product_taxes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_product_id')->constrained('invoices_products');
            $table->foreignId('tax_id')->constrained('taxes');
            $table->decimal('applied_amount', 10, 2); // Monto aplicado de este tax
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice_product_taxes');
    }
};
