<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Category extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
             $now = Carbon::now();

        DB::table('categories')->insert([
            ['name' => 'Computer Science', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Engineering', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Medical', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Economics', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Literature', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Islamic Studies', 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
