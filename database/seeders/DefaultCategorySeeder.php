<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class DefaultCategorySeeder extends Seeder
{
    public function run()
    {
        $defaults = [
            [
                'name' => 'Banking',
                'main_category' => 'Finance',
                'sub_category' => 'Bank',
                'description' => 'Bank accounts, cards',
            ],
            [
                'name' => 'Digital Passwords',
                'main_category' => 'Accounts',
                'sub_category' => 'Web & Apps',
                'description' => 'Apps, websites',
            ],
            [
                'name' => 'Insurance',
                'main_category' => 'Finance',
                'sub_category' => 'Policies',
                'description' => 'Policies & claims',
            ],
            [
                'name' => 'Medical & Emergency Info',
                'main_category' => 'Health',
                'sub_category' => 'Medical',
                'description' => 'Health reports',
            ],
        ];

        foreach ($defaults as $cat) {
            Category::updateOrCreate(
                ['name' => $cat['name']],
                [
                    'main_category' => $cat['main_category'],
                    'sub_category'  => $cat['sub_category'],
                    'description'   => $cat['description'],
                    'is_default'    => true,
                    'user_id'       => null,
                ]
            );
        }
    }
}