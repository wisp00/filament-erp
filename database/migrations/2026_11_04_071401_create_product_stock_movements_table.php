<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('product_stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_variant_id')->constrained('product_variants');
            $table->string('movement_type');
            $table->integer('quantity');
            $table->decimal('unit_cost', 15, 2)->default(0);
            $table->string('reference_type');
            $table->integer('reference_id')->index();
            $table->date('moved_at')->index();
            $table->string('note')->nullable();
            $table->timestamps();
        });
        DB::statement('ALTER TABLE product_stock_movements ADD CONSTRAINT psm_qty_nonzero CHECK (quantity <> 0 )');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_stock_movements');
    }
};
