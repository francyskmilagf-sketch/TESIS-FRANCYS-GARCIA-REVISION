<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class H5PLibrarySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('h5p_libraries')->insert([
            ['name' => 'H5P.InteractiveVideo', 'version' => '1.24', 'runnable' => '1', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'H5P.DragQuestion', 'version' => '1.14', 'runnable' => '1', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'H5P.MemoryGame', 'version' => '1.3', 'runnable' => '1', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'H5P.Flashcards', 'version' => '1.7', 'runnable' => '1', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'H5P.QuestionSet', 'version' => '1.20', 'runnable' => '1', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
