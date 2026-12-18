<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user', function (Blueprint $table) {
            $table->unsignedInteger('id_bkph')->nullable()->after('id_rph');
            $table->foreign('id_bkph')->references('id_bkph')->on('bkph')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('user', function (Blueprint $table) {
            $table->dropForeign(['id_bkph']);
            $table->dropColumn('id_bkph');
        });
    }
};