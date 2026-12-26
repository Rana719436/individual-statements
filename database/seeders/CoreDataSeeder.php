<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder; 
use Illuminate\Support\Facades\DB;
// بيانات تجربية علشان فورم يلاقي حاجة يختار منها
class CoreDataSeeder extends Seeder 
{
    public function run(): void 
    {
        DB::table('doctors')->insert
        ([ 
            ['name' => 'د/احمد محمد', 'email' => 'ahmed@example.com'], 
            ['name' => 'د/منى حسن', 'email' => 'mona@example.com'], 
            ['name' => 'د/كريم عادل', 'email' => 'karim@example.com'], 
        ]);

        DB::table('patients')->insert
        ([ 
          ['name' => 'رﻧﺎ رﺷﺪي', 'email' => 'rana@example.com'], 
          ['name' => 'محمد احمد', 'email' => 'mohamed@example.com'], 
          ['name' => 'سارة محمد', 'email' => 'sara@example.com'], 
        ]);
DB::table('services')->insert
([ 
    ['name' => 'ﻛﺸﻒ ﺑﺎﻃﻨﺔ', 'price' => 300], 
    ['name' => 'اﺳﺘﺸﺎرة', 'price' => 200], 
    ['name' => 'ﺗﺤﻠﻴﻞ دم', 'price' => 150], 
    ['name' => 'أﺷﻌﺔ', 'price' => 250],
]);
DB::table('groups')->insert
([ 
    ['name' => 'ﻛﺎش'], 
    ['name' => 'ﺗﺄﻣﻴﻦ'], 
]);
DB::table('sections')->insert
([ 
    ['name' => 'اﻟﺒﺎﻃﻨﺔ'], 
    ['name' => 'اﻷﺷﻌﺔ'], 
    ['name' => 'اﻟﺘﺤﺎﻟﻴﻞ'],
]);
}
}
