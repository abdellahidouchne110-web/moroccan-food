<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Region;

class RegionSeeder extends Seeder
{
    public function run(): void
    {
        Region::insert([
            [
                'name' => 'فاس',
                'description' => 'تشتهر فاس بالأكلات التقليدية العريقة',
            ],
            [
                'name' => 'مراكش',
                'description' => 'مدينة الطاجين والبهارات',
            ],
            [
                'name' => 'سوس',
                'description' => 'مطبخ أمازيغي غني',
            ],
        ]);
    }
}
