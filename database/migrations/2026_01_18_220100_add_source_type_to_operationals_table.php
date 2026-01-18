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
        if (!Schema::hasColumn('operationals', 'source_type')) {
            Schema::table('operationals', function (Blueprint $table) {
                // 'capital' for Modal, 'profit' for Laba
                $table->enum('source_type', ['capital', 'profit'])->default('capital')->after('amount');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('operationals', function (Blueprint $table) {
            $table->dropColumn('source_type');
        });
    }
};
