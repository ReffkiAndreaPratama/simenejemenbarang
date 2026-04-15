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
            $table->string('disposal_status')->default('active'); // active, pending_disposal, disposed
            $table->dateTime('disposed_at')->nullable();
            $table->text('disposal_reason')->nullable();
            $table->text('disposal_notes')->nullable();
            $table->string('disposal_approval_by')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('aset', function (Blueprint $table) {
            $table->dropColumn(['disposal_status', 'disposed_at', 'disposal_reason', 'disposal_notes', 'disposal_approval_by']);
        });
    }
};
