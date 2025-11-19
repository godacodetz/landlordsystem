<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up()
{
    Schema::table('leases', function (Blueprint $table) {
        // property_id column
        $table->foreignId('property_id')
              ->nullable()
              ->after('id')
              ->constrained()
              ->onDelete('cascade');

        // contract_file column
        $table->string('contract_file')->nullable()->after('status');
    });
}

public function down()
{
    Schema::table('leases', function (Blueprint $table) {
        $table->dropForeign(['property_id']);
        $table->dropColumn(['property_id', 'contract_file']);
    });
}

};
