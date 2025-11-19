<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('leases', function (Blueprint $table) {
        //$table->unsignedBigInteger('landlord_id')->after('id');
        $table->unsignedBigInteger('landlord_id')->after('id')->nullable();

        //$table->foreign('landlord_id')->references('id')->on('users')->onDelete('cascade');
    });
}

public function down()
{
    Schema::table('leases', function (Blueprint $table) {
        $table->dropForeign(['landlord_id']);
        $table->dropColumn('landlord_id');
    });
}

};
