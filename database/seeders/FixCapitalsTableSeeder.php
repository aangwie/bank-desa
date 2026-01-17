<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class FixCapitalsTableSeeder extends Seeder
{
    public function run()
    {
        try {
            if (!Schema::hasColumn('capitals', 'date')) {
                $this->command->info('Column date missing. Attempting to add...');
                
                // Try simplest alter first
                try {
                    DB::statement('ALTER TABLE capitals ADD COLUMN date DATE NULL');
                    $this->command->info('Success: Column date added.');
                } catch (\Exception $e) {
                    $this->command->error('Failed to add column via raw SQL: ' . $e->getMessage());
                    
                    // Fallback to Schema builder
                    try {
                        Schema::table('capitals', function (Blueprint $table) {
                            $table->date('date')->nullable();
                        });
                        $this->command->info('Success: Column date added via Schema.');
                    } catch (\Exception $e2) {
                        $this->command->error('Failed via Schema builder too: ' . $e2->getMessage());
                        return;
                    }
                }
            } else {
                $this->command->info('Column date already exists.');
            }

            // Now update
            try {
                DB::statement('UPDATE capitals SET date = DATE(created_at) WHERE date IS NULL');
                $this->command->info('Date column populated.');
            } catch (\Exception $e) {
                $this->command->error('Failed to populate date: ' . $e->getMessage());
            }
            
        } catch (\Exception $e) {
            $this->command->error('General failure: ' . $e->getMessage());
        }
    }
}
