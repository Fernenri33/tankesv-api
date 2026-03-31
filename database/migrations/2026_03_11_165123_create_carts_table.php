<?php

use App\Enums\CartStatus;
use App\Enums\Currency;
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
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers');
            $table->foreignId('address_id')->nullable()->constrained('addresses');
            $table->enum('status', array_column(CartStatus::cases(), 'value'))->default(CartStatus::Draft->value);
            
            $table->enum('currency', array_column(Currency::cases(), 'value'))->default(Currency::USD->value);
            
            $table->decimal('subtotal');

            $table->foreignId('coupon_code')->nullable()->constrained('coupon_codes');
            $table->decimal('delivery_fee',10,2)->nullable()->default(5.00);
            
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
        Schema::dropIfExists('carts');
    }
};
