<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RegionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            ['latakia', 'اللاذقية', 'Latakia'],
            ['latakia-countryside', 'ريف اللاذقية', 'Latakia Countryside'],
            ['tartus', 'طرطوس', 'Tartus'],
            ['tartus-countryside', 'ريف طرطوس', 'Tartus Countryside'],
            ['jableh', 'جبلة', 'Jableh'],
            ['baniyas', 'بانياس', 'Baniyas'],
            ['qardaha', 'القرداحة', 'Qardaha'],
            ['safita', 'صافيتا', 'Safita'],
            ['dreikish', 'الدريكيش', 'Dreikish'],
            ['other', 'مناطق أخرى', 'Other Areas'],
        ];

        foreach ($items as $i => [$slug, $ar, $en]) {
            \App\Models\Region::updateOrCreate(
                ['slug' => $slug],
                ['name_ar' => $ar, 'name_en' => $en, 'sort_order' => $i + 1]
            );
        }
    }
}
