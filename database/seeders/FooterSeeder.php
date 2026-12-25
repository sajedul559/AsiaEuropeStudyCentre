<?php

namespace Database\Seeders;

use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\FooterLabelContent;
use App\Models\FooterLabel;

class FooterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $allData = [
            [
                'name' => 'Company',
                'slug' => Str::slug('company'),
                'footer_label_contents' => [
                    [
                        'name' => "About Us",
                        'menu_type' => TYPE_LINK,
                        'link_url'  => '/about-us',
                        'is_external' => 0,
                        'is_target_blank' => 0,
                        'page_id'   => 1,
                        'content_position' => 'none'
                    ],
                    [
                        'name' => "Partnering",
                        'menu_type' => TYPE_LINK,
                        'link_url'  => '/partnering',
                        'is_external' => 0,
                        'is_target_blank' => 0,
                        'page_id'   => 1,
                        'content_position' => 'none'
                    ],
                    [
                        'name' => "Features",
                        'menu_type' => TYPE_LINK,
                        'link_url'  => '/features',
                        'is_external' => 0,
                        'is_target_blank' => 0,
                        'page_id'   => 1,
                        'content_position' => 'none'
                    ],
                ]
            ],
            [
                'name' => 'Feature Pages',
                'slug' => Str::slug('feature-pages'),
                'footer_label_contents' => [
                    [
                        'name' => "About Us",
                        'menu_type' => TYPE_LINK,
                        'link_url'  => '/about-us',
                        'is_external' => 0,
                        'is_target_blank' => 0,
                        'page_id'   => 1,
                        'content_position' => 'none'
                    ],
                    [
                        'name' => "Partnering",
                        'menu_type' => TYPE_LINK,
                        'link_url'  => '/partnering',
                        'is_external' => 0,
                        'is_target_blank' => 0,
                        'page_id'   => 1,
                        'content_position' => 'none'
                    ],
                    [
                        'name' => "Features",
                        'menu_type' => TYPE_LINK,
                        'link_url'  => '/features',
                        'is_external' => 0,
                        'is_target_blank' => 0,
                        'page_id'   => 1,
                        'content_position' => 'none'
                    ],
                ]
            ],
            [
                'name' => 'Quick Links',
                'slug' => Str::slug('quick-links'),
                'footer_label_contents' => [
                    [
                        'name' => "About Us",
                        'menu_type' => TYPE_LINK,
                        'link_url'  => '/about-us',
                        'is_external' => 0,
                        'is_target_blank' => 0,
                        'page_id'   => 1,
                        'content_position' => 'none'
                    ],
                    [
                        'name' => "Partnering",
                        'menu_type' => TYPE_LINK,
                        'link_url'  => '/partnering',
                        'is_external' => 0,
                        'is_target_blank' => 0,
                        'page_id'   => 1,
                        'content_position' => 'none'
                    ],
                    [
                        'name' => "Features",
                        'menu_type' => TYPE_LINK,
                        'link_url'  => '/features',
                        'is_external' => 0,
                        'is_target_blank' => 0,
                        'page_id'   => 1,
                        'content_position' => 'none'
                    ],
                ]
            ],

        ];
        foreach($allData as $data){

            $label = FooterLabel::updateOrCreate([
                'slug' => $data['slug']
            ], [
                'name' => $data['name'],
                'slug' => $data['slug'],
            ]);
            if($data['footer_label_contents']){
                foreach($data['footer_label_contents'] as $footerLabelContent){
                    $footerLabelContent['footer_label_id'] = $label->id;
                    FooterLabelContent::updateOrCreate(
                        ['footer_label_id' => $label->id, 'name' => $footerLabelContent['name']],
                        $footerLabelContent
                    );
                }
            }
        }
    }
}
