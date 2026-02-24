<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Feature;

class FeaturesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Feature::create([
            'feature_name' => 'Model',
            'feature_description' => 'This interacts with the data.',
        ]);

        Feature::create([
            'feature_name' => 'View',
            'feature_description' => 'The view manages the user interface.',
        ]);
        Feature::create([
            'feature_name' => 'Controller',
            'feature_description' => 'This helps organize the website, and it also processes user requests and logic  ',
        ]);
        Feature::create([
            'feature_name' => 'Routes',
            'feature_description' => 'Routes usually handle the URL ',
        ]);
        Feature::create([
            'feature_name' => 'Middleware',
            'feature_description' => 'This filters the request before going to the webpage, Mostly handles the authentication of the page.',
        ]);
        Feature::create([
            'feature_name' => 'Blade Templates',
            'feature_description' => 'Pre-made templates for layout. This makes it easier and efficient for programmers. ',
        ]);
        Feature::create([
            'feature_name' => 'Migrations',
            'feature_description' => 'Allows programmers to manage and version control the database structure using PHP code.',
        ]);
        Feature::create([
            'feature_name' => 'Seeders',
            'feature_description' => 'The seeders populate the table ',
        ]);
        Feature::create([
            'feature_name' => 'Database',
            'feature_description' => 'This is where data is stored',
        ]);
        Feature::create([
            'feature_name' => 'Eloquent ORM',
            'feature_description' => 'The Eloquent ORM simplifies SQL commands into, PHP syntax for efficiency.',
        ]);
    }
}
