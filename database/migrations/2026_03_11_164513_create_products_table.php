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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string("name",100)->unique();
            $table->string("sku",32)->nullable()->unique();
            $table->text("description")->nullable();
            $table->string('img',255);
            $table->foreignId('subcategory_id')->constrained('subcategories');
            $table->foreignId('unit_id')->constrained('units'); 
            $table->boolean('is_active')->default(true);
            $table->integer('qty_hand');
            $table->integer('qty_reserved');
            //$table->integer('case_unit');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
