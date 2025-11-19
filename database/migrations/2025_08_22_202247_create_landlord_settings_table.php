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
    Schema::create('landlord_settings', function (Blueprint $table) {
        $table->id();
        $table->foreignId('landlord_id')->constrained('users')->onDelete('cascade');

        // Payment
        $table->string('payment_gateway')->nullable(); // mpesa, paypal, stripe
        $table->json('payment_config')->nullable();   // api keys, client id, secret n.k.

        // SMS & Email
        $table->string('sms_provider')->nullable();
        $table->json('sms_config')->nullable();
        $table->string('email_provider')->nullable();
        $table->json('email_config')->nullable();

        // File Storage
        $table->string('storage_disk')->nullable(); // local, s3, digitalocean
        $table->json('storage_config')->nullable();

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('landlord_settings');
    }
};
