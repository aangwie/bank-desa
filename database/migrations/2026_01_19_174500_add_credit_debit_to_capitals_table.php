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
        Schema::table('capitals', function (Blueprint $table) {
            $table->decimal('credit', 15, 2)->default(0)->after('date');
            $table->decimal('debit', 15, 2)->default(0)->after('credit');
        });

        // Migrate existing data: set credit = amount for existing records
        \DB::table('capitals')->update(['credit' => \DB::raw('amount'), 'debit' => 0]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('capitals', function (Blueprint $table) {
            $table->dropColumn(['credit', 'debit']);
        });
    }
};
