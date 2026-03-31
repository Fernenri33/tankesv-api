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
        Schema::create('bills_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products');
            $table->foreignId(column: 'bill_id')->constrained('bills');
            
            $table->string('product_name_snapshot');
            $table->string('product_sku_snapshot')->nullable();

            $table->decimal('qty',10,2);
            $table->boolean('case_type')->default(false);
            $table->decimal('unit_price',10,2);
            
            $table->decimal('subtotal',10,2); // unit_price x qty
            $table->decimal('tax_amount',10,2)->default(0.00);
            $table->decimal('discount_amount',10,2)->default(0.00);
            
            $table->decimal('total',10,2); // subtotal + tax - discount
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bills_products');
    }
};
