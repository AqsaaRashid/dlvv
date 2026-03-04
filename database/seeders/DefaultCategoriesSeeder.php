<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DefaultCategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
{
    $defaults = [
        ['name' => 'Banking', 'description' => 'Bank accounts, cards', 'is_default' => true],
        ['name' => 'Digital Passwords', 'description' => 'Apps, websites', 'is_default' => true],
        ['name' => 'Insurance', 'description' => 'Policies & claims', 'is_default' => true],
        ['name' => 'Medical & Emergency Info', 'description' => 'Health reports', 'is_default' => true],
    ];

    foreach ($defaults as $cat) {
        \App\Models\Category::firstOrCreate(
            ['name' => $cat['name']],
            $cat
        );
    }
}

}
