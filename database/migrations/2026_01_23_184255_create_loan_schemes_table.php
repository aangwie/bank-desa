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
        Schema::create('loan_schemes', function (Blueprint $table) {
            $table->id();
            $table->integer('duration')->unique()->comment('Duration in months');
            $table->decimal('interest_rate', 5, 2);
            $table->decimal('savings_rate', 5, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loan_schemes');
    }
};
