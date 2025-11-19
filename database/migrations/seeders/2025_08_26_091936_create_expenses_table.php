<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lease_id')->constrained()->cascadeOnDelete(); // Mkataba/Lease
            $table->foreignId('landlord_id')->constrained('users')->cascadeOnDelete(); // Landlord
            $table->string('title'); // Kichwa cha expense
            $table->decimal('amount', 10, 2); // Kiasi cha expense
            $table->text('notes')->nullable(); // Maelezo ya ziada
            $table->date('expense_date'); // Tarehe ya expense
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
