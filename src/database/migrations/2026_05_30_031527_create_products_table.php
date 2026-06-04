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
            $table->foreignId('category_id')->constrained('product_categories');

            //$table->foreignId('supplier_id')->nullable()->constrained('suppliers');

            $table->string('generic_name')->nullable();
            $table->string('strength')->nullable();
            $table->string('unit')->nullable();

            $table->tinyInteger('sort_order')->default(0);
            $table->unsignedTinyInteger('status_code')->default(1);

            $table->foreignId('user_id')->constrained('users');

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
