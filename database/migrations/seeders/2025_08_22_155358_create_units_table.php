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
    Schema::create('units', function (Blueprint $table) {
        $table->id();
        $table->foreignId('property_id')->constrained()->cascadeOnDelete();
        $table->string('unit_number');
        $table->decimal('rent_amount', 12, 2);
        $table->decimal('deposit_amount', 12, 2)->default(0);
        $table->boolean('is_occupied')->default(false);
        $table->timestamps();
        $table->unique(['property_id','unit_number']);
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};
