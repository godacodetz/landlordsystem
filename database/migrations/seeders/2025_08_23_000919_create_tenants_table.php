<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('tenants', function (Blueprint $table) {
           $table->id();
           $table->unsignedBigInteger('user_id');
           $table->unsignedBigInteger('landlord_id');
           $table->string('code_id');
           $table->unsignedBigInteger('property_id')->nullable();
           $table->timestamps();

           $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
           $table->foreign('landlord_id')->references('id')->on('users')->onDelete('cascade');
           $table->foreign('property_id')->references('id')->on('properties')->onDelete('set null');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
