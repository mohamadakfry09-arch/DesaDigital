<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pengajuan', function (Blueprint $table) {
            if (!\Illuminate\Support\Facades\Schema::hasColumn('pengajuan', 'tanggal_diserahkan')) {
                $table->dateTime('tanggal_diserahkan')->nullable();
            }
            if (!\Illuminate\Support\Facades\Schema::hasColumn('pengajuan', 'tanggal_diterima')) {
                $table->dateTime('tanggal_diterima')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengajuan', function (Blueprint $table) {
            $table->dropColumn(['tanggal_diserahkan', 'tanggal_diterima']);
        });
    }
};
