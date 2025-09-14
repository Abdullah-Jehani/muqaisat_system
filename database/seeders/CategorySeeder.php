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
        $categories = [
            [
                'name' => 'Buildings',
                'slug' => 'buildings',
                'description' => 'Residential and commercial building construction',
                'icon' => 'building-office',
                'color' => '#3b82f6',
                'sort_order' => 1,
            ],
            [
                'name' => 'Roads & Infrastructure',
                'slug' => 'roads-infrastructure',
                'description' => 'Road construction, bridges, and transportation infrastructure',
                'icon' => 'road',
                'color' => '#ef4444',
                'sort_order' => 2,
            ],
            [
                'name' => 'Water Systems',
                'slug' => 'water-systems',
                'description' => 'Water supply, treatment, and distribution systems',
                'icon' => 'water-droplet',
                'color' => '#06b6d4',
                'sort_order' => 3,
            ],
            [
                'name' => 'Storage Tanks',
                'slug' => 'storage-tanks',
                'description' => 'Water storage tanks and reservoirs',
                'icon' => 'cylinder',
                'color' => '#8b5cf6',
                'sort_order' => 4,
            ],
            [
                'name' => 'Parks & Recreation',
                'slug' => 'parks-recreation',
                'description' => 'Public parks, recreational facilities, and landscaping',
                'icon' => 'tree',
                'color' => '#10b981',
                'sort_order' => 5,
            ],
            [
                'name' => 'Power & Electrical',
                'slug' => 'power-electrical',
                'description' => 'Electrical systems, power distribution, and renewable energy',
                'icon' => 'bolt',
                'color' => '#f59e0b',
                'sort_order' => 6,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
