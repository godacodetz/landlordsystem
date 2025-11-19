<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up()
{
    Schema::table('messages', function (Blueprint $table) {
        $table->unsignedBigInteger('ticket_id')->after('id');

        $table->foreign('ticket_id')->references('id')->on('support_tickets')->onDelete('cascade');
    });
}

public function down()
{
    Schema::table('messages', function (Blueprint $table) {
        $table->dropForeign(['ticket_id']);
        $table->dropColumn('ticket_id');
    });
}

};
