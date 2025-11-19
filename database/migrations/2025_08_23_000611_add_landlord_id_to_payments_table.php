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
    Schema::table('payments', function (Blueprint $table) {
        $table->unsignedBigInteger('landlord_id')->after('id');

        // foreign key reference
        $table->foreign('landlord_id')->references('id')->on('users')->onDelete('cascade');
    });
}

public function down()
{
    Schema::table('payments', function (Blueprint $table) {
        $table->dropForeign(['landlord_id']);
        $table->dropColumn('landlord_id');
    });
}

};
