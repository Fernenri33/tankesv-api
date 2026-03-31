<?php

use App\Enums\Currency;
use App\Enums\SalesOrderStatus;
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
        Schema::create('sales_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers');
            $table->foreignId('cart_id')->constrained('carts');
            $table->enum('status', array_column(SalesOrderStatus::cases(), 'value'))->default(SalesOrderStatus::Draft->value);
            
            $table->enum('currency', array_column(Currency::cases(), 'value'))->default(Currency::USD->value);
            
            $table->decimal('subtotal',10,2);
            
            $table->decimal('cupon_amount',10,2);
            $table->decimal('delivery_amount',10,2)->nullable();

            $table->decimal('total',10,2);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales_orders');
    }
};
