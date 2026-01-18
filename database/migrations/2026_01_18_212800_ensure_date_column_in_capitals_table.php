<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('capitals', 'date')) {
            Schema::table('capitals', function (Blueprint $table) {
                $table->date('date')->nullable()->after('source');
            });
            
            // Populate date from created_at for existing records
            DB::statement('UPDATE capitals SET date = DATE(created_at) WHERE date IS NULL');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('capitals', 'date')) {
            Schema::table('capitals', function (Blueprint $table) {
                $table->dropColumn('date');
            });
        }
    }
};
