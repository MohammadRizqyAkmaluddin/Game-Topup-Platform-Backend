<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TopupSelectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $selection = [
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 28900, 'quantity' => null],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 1422, 'quantity' => 5],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 2830, 'quantity' => 10],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 3342, 'quantity' => 12],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 5223, 'quantity' => 19],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 7619, 'quantity' => 28],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 9003, 'quantity' => 33],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 9511, 'quantity' => 36],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 11363, 'quantity' => 44],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 14202, 'quantity' => 54],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 15148, 'quantity' => 59],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 18464, 'quantity' => 71],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 21772, 'quantity' => 85],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 25397, 'quantity' => 97],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 29456, 'quantity' => 113],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 33029, 'quantity' => 128],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 37027, 'quantity' => 144],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 43548, 'quantity' => 170],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 56460, 'quantity' => 219],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 61210, 'quantity' => 240],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 71442, 'quantity' => 278],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 76434, 'quantity' => 301],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 86457, 'quantity' => 340],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 96954, 'quantity' => 381],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 104100, 'quantity' => 408],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 109562, 'quantity' => 425],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 116610, 'quantity' => 452],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 130983, 'quantity' => 510],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 134591, 'quantity' => 522],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 141947, 'quantity' => 568],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 150935, 'quantity' => 601],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 189115, 'quantity' => 750],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 217638, 'quantity' => 875],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 235164, 'quantity' => 960],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 238770, 'quantity' => 977],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 256815, 'quantity' => 1050],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 279345, 'quantity' => 1134],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 284838, 'quantity' => 1159],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 300155, 'quantity' => 1220],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 349092, 'quantity' => 1412],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 374618, 'quantity' => 1507],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 414591, 'quantity' => 1672],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 434610, 'quantity' => 1750],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 469924, 'quantity' => 2010],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 518606, 'quantity' => 2199],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 556357, 'quantity' => 2350],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 606175, 'quantity' => 2536],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 621074, 'quantity' => 2625],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 694187, 'quantity' => 2904],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 844080, 'quantity' => 3481],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 871193, 'quantity' => 3693],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 939824, 'quantity' => 4020],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 1082528, 'quantity' => 4588],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 1127737, 'quantity' => 4830],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 1314560, 'quantity' => 5568],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 1416574, 'quantity' => 6001],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 1591266, 'quantity' => 6840],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 1805836, 'quantity' => 7660],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 1881188, 'quantity' => 8040],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 2059276, 'quantity' => 8850],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 2260051, 'quantity' => 9588],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 2351477, 'quantity' => 10050],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 2770262, 'quantity' => 11670],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 2830125, 'quantity' => 12060],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 3041912, 'quantity' => 14814],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 3896982, 'quantity' => 16500],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 4702931, 'quantity' => 20100],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 4980773, 'quantity' => 21330],
            ['game_id' => 1, 'item_type_id' => 1, 'price' => 6825995, 'quantity' => 28980],
        ];

        DB::table('topup_selections')->insert($selection);
    }
}
