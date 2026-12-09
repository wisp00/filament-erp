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
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->string('category')->index();
            $table->string('material_type')->nullable();
            $table->string('variety')->nullable();
            $table->string('color')->nullable();
            $table->integer('gsm')->nullable();
            $table->string('uom');
            $table->decimal('min_stock', 15, 2)->default(0);
            $table->decimal('stock_on_hand', 15, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }   
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};
