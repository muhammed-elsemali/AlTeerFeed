<?php

namespace Database\Seeders;

use App\Models\PriceItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * يجهّز قائمة المواد في جدول الأسعار (بدون أسعار)، ومناطق التغطية.
     * حساب المدير يُنشأ بالأمر: php artisan teer:admin
     */
    public function run(): void
    {
        $items = [
            'feed' => [
                'علف الطير حليب',
                'علف الطير تسمين - بيليت خشن',
                'علف الطير تسمين - بيليت ناعم',
                'علف الطير تسمين - جرشة',
                'علف الطير إكسترا',
                'علف الطير فروج',
            ],
            'grains' => ['ذرة بلدية', 'ذرة أرجنتيني', 'ذرة بيضاء', 'شعير بلدي', 'حنطة'],
            'legumes' => ['عدس', 'جلبان مغربل', 'فول'],
            'meal' => ['كسبة أول', 'صويا', 'نخالة'],
            'green' => ['برسيم فرازة'],
        ];

        $sort = 0;
        foreach ($items as $group => $names) {
            foreach ($names as $name) {
                PriceItem::query()->firstOrCreate(
                    ['name' => $name, 'group' => $group],
                    ['sort' => ++$sort, 'is_active' => true],
                );
            }
        }

        $this->call(CoverageSeeder::class);
    }
}
