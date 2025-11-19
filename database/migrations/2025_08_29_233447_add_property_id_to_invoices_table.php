<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // 2025_08_29_233447_add_property_id_to_invoices_table.php
public function up()
{
    Schema::table('invoices', function (Blueprint $table) {
        // kama unataka ibadilike kuwa unsignedBigInteger
        $table->unsignedBigInteger('property_id')->nullable()->change();
    });
}

public function down()
{
    Schema::table('invoices', function (Blueprint $table) {
        // rudisha kama int normal (au futa kama uliongeza nullable)
        $table->integer('property_id')->change();
    });
}

};
