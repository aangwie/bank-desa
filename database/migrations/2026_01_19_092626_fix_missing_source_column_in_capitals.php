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
        Schema::table('capitals', function (Blueprint $table) {
            // Check and add 'source' if missing
            if (!Schema::hasColumn('capitals', 'source')) {
                $table->string('source')->default('Unknown');
            }

            // Check and add 'date' if missing
            if (!Schema::hasColumn('capitals', 'date')) {
                $table->date('date')->nullable();
            }

            // Check and add 'description' if missing
            if (!Schema::hasColumn('capitals', 'description')) {
                $table->text('description')->nullable();
            }
        });

        // Populate date for existing records if it was just created/is null
        if (Schema::hasColumn('capitals', 'date')) {
            DB::statement('UPDATE capitals SET date = DATE(created_at) WHERE date IS NULL');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('capitals', function (Blueprint $table) {
            // We generally don't want to drop columns in a fix migration in case data relies on them,
            // but for completeness of a migration structure:
            if (Schema::hasColumn('capitals', 'description')) {
                $table->dropColumn('description');
            }
            if (Schema::hasColumn('capitals', 'date')) {
                $table->dropColumn('date');
            }
            if (Schema::hasColumn('capitals', 'source')) {
                $table->dropColumn('source');
            }
        });
    }
};
