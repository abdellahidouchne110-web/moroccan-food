<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Dish;

class DishSeeder extends Seeder
{
    public function run(): void
    {
        Dish::insert([
            [
                'name' => 'الكسكس',
                'description' => 'طبق مغربي تقليدي',
                'ingredients' => 'سميد، لحم، خضر، توابل',
                'steps' => 'تحضير السميد، طهي الخضر، التقديم',
                'category' => 'dish',
                'occasion' => 'الجمعة',
                'region_id' => 1,
            ],
            [
                'name' => 'الحريرة',
                'description' => 'شوربة مغربية مشهورة',
                'ingredients' => 'طماطم، عدس، حمص، لحم',
                'steps' => 'طهي المكونات، التقديم',
                'category' => 'dish',
                'occasion' => 'رمضان',
                'region_id' => 2,
            ],
            [
                'name' => 'الشباكية',
                'description' => 'حلوى مغربية رمضانية',
                'ingredients' => 'دقيق، سمسم، عسل',
                'steps' => 'العجن، القلي، التغطية بالعسل',
                'category' => 'sweet',
                'occasion' => 'رمضان',
                'region_id' => 3,
            ],
        ]);
    }
}
