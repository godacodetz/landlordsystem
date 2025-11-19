<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            //$table->string('type')->default('rent_payment')->after('id');
            $table->unsignedBigInteger('tenant_id')->nullable()->after('landlord_id');
            //$table->unsignedBigInteger('landlord_id')->nullable()->after('tenant_id');

            $table->foreign('tenant_id')->references('id')->on('users')->onDelete('cascade');
            //$table->foreign('landlord_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
           // $table->dropForeign(['landlord_id']);
            $table->dropColumn(['tenant_id']);
        });
    }
};

