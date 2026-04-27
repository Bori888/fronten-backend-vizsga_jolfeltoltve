<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Tema;

class TemaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // disable foreign key checks for truncate
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Tema::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        Tema::create([ 'temanev' => 'Alap', 'leiras' => 'Alap témák' ]);
        Tema::create([ 'temanev' => 'Középhaladó', 'leiras' => 'Középhaladó témák' ]);
    }
}
