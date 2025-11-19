<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            // Ongeza column kama haipo
            if (!Schema::hasColumn('invoices', 'landlord_id')) {
                $table->unsignedBigInteger('landlord_id')->after('id');
            }

            // Ongeza foreign key
            $table->foreign('landlord_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            // Angalia kama foreign key ipo kisha iondoe
            $sm = Schema::getConnection()->getDoctrineSchemaManager();
            $foreignKeys = $sm->listTableForeignKeys('invoices');
            foreach ($foreignKeys as $fk) {
                if ($fk->getLocalColumns()[0] === 'landlord_id') {
                    $table->dropForeign([$fk->getName()]);
                }
            }

            // Ondoa column
            if (Schema::hasColumn('invoices', 'landlord_id')) {
                $table->dropColumn('landlord_id');
            }
        });
    }
};

