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
        Schema::create('invoices_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('price_id')->constrained('prices');
            $table->foreignId('so_id')->constrained('sales_orders');
            
            $table->string('product_name_snapshot');
            $table->string('product_sku_snapshot');

            $table->boolean('case_type')->default(false);
            $table->decimal('units_per_price',10,2);
            $table->decimal('price_quantity',10,2);
            $table->decimal('base_units',10,2);
            $table->decimal('unit_price_amount',10,2);

            $table->decimal('subtotal',10,2); // unit_price_amount x price_quantity

            $table->decimal('tax_amount',10,2);
            $table->decimal('discount_amount',10,2)->nullable()->default(0.0);

            $table->decimal('total',10,2); // subtotal + tax - discount_amount
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices_products');
    }
};
