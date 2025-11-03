<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::create([
            'name' => 'Web Programming',
            'slug' => 'web-programming',
            'color' => 'green'
        ]);

        Category::create([
            'name' => 'Design',
            'slug' => 'desaign',
            'color' => 'red'
        ]);

         Category::create([
            'name' => 'Enggineering',
            'slug' => 'enggineering',
            'color' => 'blue'
        ]);

         Category::create([
            'name' => 'AI & Machine Learning',
            'slug' => 'ai-machine-learning',
            'color' => 'yellow'
        ]);
    }
}
