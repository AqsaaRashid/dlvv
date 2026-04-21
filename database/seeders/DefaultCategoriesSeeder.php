<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DefaultCategoriesSeeder extends Seeder
{
    public function run()
    {
        $defaults = [

            [
                'name' => 'Banking',
                'description' => 'Bank accounts, cards',
                'icon' => 'bi bi-bank',
                'is_default' => true
            ],

            [
                'name' => 'Digital Passwords',
                'description' => 'Apps, websites',
                'icon' => 'bi bi-laptop',
                'is_default' => true
            ],

            [
                'name' => 'Insurance',
                'description' => 'Policies & claims',
                'icon' => 'bi bi-shield-check',
                'is_default' => true
            ],

            [
                'name' => 'Medical & Emergency Info',
                'description' => 'Health reports',
                'icon' => 'bi bi-heart-pulse',
                'is_default' => true
            ],

        ];

        foreach ($defaults as $cat) {
            \App\Models\Category::updateOrCreate(
                ['name' => $cat['name']],
                $cat
            );
        }
    }
}