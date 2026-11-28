<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Listing;
use App\Models\Region;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoListingSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'demo@example.com'],
            ['name' => 'محمد أحمد', 'whatsapp' => '963944000000', 'password' => Hash::make('password')]
        );

        $cat = Category::pluck('id', 'slug');
        $reg = Region::pluck('id', 'slug');

        // [العنوان، التصنيف، المنطقة، السعر، مميز؟]
        $items = [
            ['شقة 120م² للبيع مع إطلالة بحرية', 'real-estate', 'latakia', 650000000, true],
            ['كيا ريو 2018 بحالة ممتازة', 'cars', 'tartus', 185000000, true],
            ['آيفون 13 برو 256GB مستعمل نظيف', 'electronics', 'jableh', 12500000, true],
            ['غرفة نوم كاملة خشب زان', 'furniture', 'latakia', 22000000, true],
            ['محل تجاري للإيجار على الشارع العام', 'real-estate', 'tartus', 3500000, false],
            ['لابتوب Dell i7 جيل عاشر', 'electronics', 'latakia', 9800000, false],
            ['كنبة زاوية 6 مقاعد حالة ممتازة', 'furniture', 'qardaha', 7500000, false],
            ['سباك لأعمال الصيانة والتمديدات', 'services', 'safita', 150000, false],
            ['دراجة نارية 125cc موديل 2021', 'cars', 'dreikish', 14000000, false],
            ['أرض 500م² للبيع قرب البحر', 'real-estate', 'baniyas', 900000000, false],
            ['تلفزيون سمارت 55 إنش', 'electronics', 'jableh', 8200000, false],
            ['فستان سهرة جديد لم يُستخدم', 'clothing', 'latakia', 1200000, false],
            ['مطلوب محاسب لشركة تجارية', 'jobs', 'tartus', 2500000, false],
            ['سيارة هيونداي أفانتي 2015', 'cars', 'latakia-countryside', 95000000, false],
            ['طاولة طعام 6 كراسي', 'furniture', 'baniyas', 4500000, false],
            ['خدمات نقل أثاث داخل المحافظة', 'services', 'tartus-countryside', 600000, false],
            ['سماعات بلوتوث أصلية', 'electronics', 'other', 850000, false],
            ['جاكيت جلد رجالي', 'clothing', 'jableh', 950000, false],
        ];

        Listing::unguarded(function () use ($items, $user, $cat, $reg) {
            foreach ($items as $i => [$title, $c, $r, $price, $featured]) {
                Listing::create([
                    'user_id' => $user->id,
                    'category_id' => $cat[$c],
                    'region_id' => $reg[$r],
                    'title' => $title,
                    'description' => "وصف تجريبي للإعلان.\nالحالة جيدة والسعر قابل للتفاوض البسيط للجادين فقط.",
                    'price' => $price,
                    'status' => Listing::STATUS_APPROVED,
                    'is_featured' => $featured,
                    'published_at' => now()->subMinutes(($i + 1) * 47),
                ]);
            }
        });
    }
}