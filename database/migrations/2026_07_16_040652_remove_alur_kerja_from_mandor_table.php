<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mandor', function (Blueprint $table) {
            $table->dropColumn('alur_kerja');
        });
    }

    public function down(): void
    {
        Schema::table('mandor', function (Blueprint $table) {
            $table->string('alur_kerja', 10)->comment('Contoh: Alur A, Alur B, Alur C');
        });
    }
};