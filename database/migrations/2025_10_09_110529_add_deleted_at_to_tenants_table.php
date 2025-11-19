<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::table('tenants', function (Blueprint $table) {
        $table->softDeletes(); // itaongeza column deleted_at (nullable timestamp)
    });
}

public function down(): void
{
    Schema::table('tenants', function (Blueprint $table) {
        $table->dropSoftDeletes(); // itaondoa column deleted_at ukirudisha migration
    });
}

};
