<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            ['cars', 'سيارات', 'Cars'],
            ['real-estate', 'عقارات', 'Real Estate'],
            ['electronics', 'إلكترونيات', 'Electronics'],
            ['furniture', 'أثاث', 'Furniture'],
            ['jobs', 'وظائف', 'Jobs'],
            ['services', 'خدمات', 'Services'],
            ['clothing', 'ألبسة', 'Clothing'],
            ['misc', 'متنوعات', 'Miscellaneous'],
        ];

        foreach ($items as $i => [$slug, $ar, $en]) {
            \App\Models\Category::updateOrCreate(
                ['slug' => $slug],
                ['name_ar' => $ar, 'name_en' => $en, 'sort_order' => $i + 1]
            );
        }
    }
}
