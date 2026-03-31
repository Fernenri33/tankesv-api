<?php

use App\Enums\BillStatus;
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
        Schema::create('bills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->constrained('suppliers');
            $table->foreignId('po_id')->constrained('purchases_orders');
            
            $table->enum('currency', array_column(Currency::cases(), 'value'))->default(Currency::USD->value);
            
            $table->decimal('subtotal',10,2);
            $table->decimal('delivery_amount',10,2)->nullable()->default(0.00);
            $table->decimal('tax_amount',10,2)->default(0.00);
            $table->decimal('discount_amount',10,2)->default(0.00);
            
            $table->decimal('total',10,2);
            $table->enum('status', array_column(BillStatus::cases(), 'value'))->default(BillStatus::Draft->value);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bills');
    }
};
