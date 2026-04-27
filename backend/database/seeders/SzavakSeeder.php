<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Szavak;

class SzavakSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Szavak::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        Szavak::create([ 'angol' => 'beautiful', 'magyar' => 'gyönyörű', 'tema_id' => 1 ]);
        Szavak::create([ 'angol' => 'diligent', 'magyar' => 'szorgalmas', 'tema_id' => 1 ]);
        Szavak::create([ 'angol' => 'curious', 'magyar' => '', 'tema_id' => 1 ]);

        Szavak::create([ 'angol' => 'apple', 'magyar' => 'alma', 'tema_id' => 2 ]);
        Szavak::create([ 'angol' => 'banana', 'magyar' => 'banán', 'tema_id' => 2 ]);
    }
}
