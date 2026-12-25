<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $menus = ['Primary'];
        foreach ($menus as $menu) {
            Menu::updateOrCreate(
                ['name' => $menu],
                [
                    'name' => $menu,
                    'slug' => Str::slug($menu),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
