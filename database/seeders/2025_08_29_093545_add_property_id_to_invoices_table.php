<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('invoices', function (Blueprint $table) {
        $table->unsignedBigInteger('property_id')->nullable()->after('id'); // kwanza nullable
    });
}

public function down(): void
{
    Schema::table('invoices', function (Blueprint $table) {
        $table->dropForeign(['property_id']);
        $table->dropColumn('property_id');
    });
}

};
