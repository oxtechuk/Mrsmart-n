<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class YearsTableSeeder extends Seeder
{
    public function run()
    {
        $years = [];
        for ($i = 2026; $i >= 1990; $i--) {
            $years[] = ['name' => (string)$i];
        }
        DB::table('years')->insert($years);
    }
}
