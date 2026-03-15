<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ItemTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $type = [
            ['type' => 'Diamonds'],
            ['type' => 'UC'],
            ['type' => 'Genesis Crystal'],
            ['type' => 'Robux'],
            ['type' => 'Tokens'],
            ['type' => 'CP'],
            ['type' => 'Coins'],
            ['type' => 'Diamond Lock'],
            ['type' => 'Blue Gem Lock'],
            ['type' => 'World Lock'],
            ['type' => 'Legendary Lock'],
            ['type' => 'Builder Lock'],
            ['type' => 'Royal Lock'],
        ];

        DB::table('item_types')->insert($type);
    }
}
