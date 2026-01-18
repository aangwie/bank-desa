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
            $table->unsignedBigInteger('operational_id')->nullable()->after('id');
            // We don't strictly enforce foreign key constraint to avoid issues if operational is force deleted, 
            // but normally we would. For flexibility here, we'll keep it as a logical link or add index.
            $table->index('operational_id');
        });

        Schema::table('profits', function (Blueprint $table) {
            $table->unsignedBigInteger('operational_id')->nullable()->after('id');
            $table->index('operational_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('capitals', function (Blueprint $table) {
            $table->dropColumn('operational_id');
        });

        Schema::table('profits', function (Blueprint $table) {
            $table->dropColumn('operational_id');
        });
    }
};
