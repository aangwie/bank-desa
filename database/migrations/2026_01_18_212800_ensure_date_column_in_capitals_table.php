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
        // 1. Ensure 'amount' column exists
        if (!Schema::hasColumn('capitals', 'amount')) {
            Schema::table('capitals', function (Blueprint $table) {
                $table->decimal('amount', 15, 2)->default(0);
            });
        }

        // 2. Ensure 'source' column exists
        if (!Schema::hasColumn('capitals', 'source')) {
            Schema::table('capitals', function (Blueprint $table) {
                $table->string('source')->default('Unknown');
            });
        }

        // 3. Ensure 'date' column exists
        if (!Schema::hasColumn('capitals', 'date')) {
            Schema::table('capitals', function (Blueprint $table) {
                // Not using 'after' to avoid errors if previous columns are missing during this specific statement context
                $table->date('date')->nullable();
            });
            
            // Populate date from created_at for existing records
            DB::statement('UPDATE capitals SET date = DATE(created_at) WHERE date IS NULL');
        }

        // 4. Ensure 'description' column exists
        if (!Schema::hasColumn('capitals', 'description')) {
            Schema::table('capitals', function (Blueprint $table) {
                $table->text('description')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('capitals', function (Blueprint $table) {
            if (Schema::hasColumn('capitals', 'date')) {
                $table->dropColumn('date');
            }
            if (Schema::hasColumn('capitals', 'source')) {
                $table->dropColumn('source');
            }
             if (Schema::hasColumn('capitals', 'amount')) {
                $table->dropColumn('amount');
            }
             if (Schema::hasColumn('capitals', 'description')) {
                $table->dropColumn('description');
            }
        });
    }
};
