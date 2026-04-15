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
        Schema::table('aset', function (Blueprint $table) {
            $table->dateTime('last_maintenance')->nullable()->comment('Tanggal maintenance terakhir');
            $table->dateTime('next_maintenance')->nullable()->comment('Jadwal maintenance berikutnya');
            $table->string('maintenance_status')->default('normal')->comment('Status maintenance: normal, pending, urgent');
            $table->text('maintenance_notes')->nullable()->comment('Catatan maintenance');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('aset', function (Blueprint $table) {
            $table->dropColumn('last_maintenance');
            $table->dropColumn('next_maintenance');
            $table->dropColumn('maintenance_status');
            $table->dropColumn('maintenance_notes');
        });
    }
};
