<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class GameSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $games = [
            ['name' => 'Mobile Legends', 'image' => 'ml.png'],
            ['name' => 'Garena Free Fire', 'image' => 'ff.png'],
            ['name' => 'Honor Of Kings', 'image' => 'hok.png'],
            ['name' => 'PUBG Mobile', 'image' => 'pubg.png'],
            ['name' => 'Roblox', 'image' => 'roblox.png'],
            ['name' => 'Growtopia', 'image' => 'gt.png'],
            ['name' => 'COD Mobile', 'image' => 'cod.pnggen'],
            ['name' => 'Genshin Impact', 'image' => 'gi.png']
        ];

        DB::table('games')->insert($games);
    }
}
