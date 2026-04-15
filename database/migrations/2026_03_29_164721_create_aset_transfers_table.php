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
        Schema::create('aset_transfers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aset_id')->constrained('aset')->onDelete('cascade');
            $table->foreignId('from_ruangan_id')->nullable()->constrained('ruangan')->onDelete('set null');
            $table->foreignId('to_ruangan_id')->constrained('ruangan')->onDelete('cascade');
            $table->foreignId('transferred_by')->constrained('users')->onDelete('restrict');
            $table->text('keterangan')->nullable();
            $table->string('status', 50)->default('completed');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aset_transfers');
    }
};
