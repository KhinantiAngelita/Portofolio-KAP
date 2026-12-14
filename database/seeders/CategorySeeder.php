<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Graphic Design',  'slug' => 'graphic-design',  'icon' => '🎨', 'order' => 1],
            ['name' => 'Motion Graphic',  'slug' => 'motion-graphic',  'icon' => '✨', 'order' => 2],
            ['name' => 'UI/UX',           'slug' => 'ui-ux',           'icon' => '🖥', 'order' => 3],
            ['name' => 'Web Dev',         'slug' => 'web-dev',         'icon' => '💻', 'order' => 4],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}