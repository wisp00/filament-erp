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
        Schema::create('material_stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_id')->constrained('materials');
            $table->string('movement_type');
            $table->decimal('quantity', 15, 2);
            $table->decimal('unit_cost', 15, 2)->default(0);
            $table->string('reference_type');
            $table->integer('reference_id')->index();
            $table->date('moved_at')->index();
            $table->string('note')->nullable();
            $table->timestamps();
        });
        DB::statement('ALTER TABLE material_stock_movements ADD CONSTRAINT msm_qty_nonzero CHECK (quantity <> 0 )');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('material_stock_movements');
    }
};
