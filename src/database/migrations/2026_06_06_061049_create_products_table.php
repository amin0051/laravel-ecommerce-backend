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

    $table->string('product_name');
    $table->string('generic_name')->nullable();

    $table->foreignId('category_id')->constrained('product_categories')->onDelete('cascade');
    $table->foreignId('supplier_id')->constrained()->onDelete('restrict');

    $table->string('manufacturer')->nullable();

    $table->decimal('purchase_price', 10, 2);
    $table->decimal('selling_price', 10, 2);

    $table->integer('stock_quantity')->default(0);
    $table->integer('minimum_stock')->default(0);

    $table->string('batch_no')->nullable();
    $table->date('expiry_date');

    $table->string('barcode')->unique()->nullable();

    $table->tinyInteger('sort_order')->default(0);
    $table->unsignedBigInteger('status_code')->default(1);
    $table->unsignedBigInteger('user_id');

    $table->timestamps();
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
