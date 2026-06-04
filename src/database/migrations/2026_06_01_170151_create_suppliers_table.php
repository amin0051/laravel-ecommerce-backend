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
Schema::create('suppliers', function (Blueprint $table) {
    $table->id();
    $table->string('supplier_name');
    $table->string('contact_person')->nullable();
    $table->string('phone')->unique();
    $table->string('email')->nullable()->unique();
    $table->text('address')->nullable();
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
        Schema::dropIfExists('suppliers');
    }
};
