<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Template;

class TemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $templates = [
            [
                'name' => 'Home',
                'slug' => 'home',
            ],
            [
                'name' => 'About Us',
                'slug' => 'about-us'
            ],
            [
                'name' => 'Features',
                'slug' => 'feature',
            ],
            [
                'name' => 'Partnering',
                'slug' => 'partnering',
            ],
            [
                'name' => 'Teams',
                'slug' => 'team',
            ],

            [
                'name' => 'Media Center',
                'slug' => 'media-center'
            ],
            [
                'name' => 'Download Center',
                'slug' => 'download-center'
            ],
            [
                'name' => 'Default',
                'slug' => 'default'
            ],


        ];
        Template::truncate();
        foreach ($templates as $template) {
            Template::create($template);
        }
    }
}
