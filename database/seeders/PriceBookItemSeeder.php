<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\PriceBookItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PriceBookItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::all()->keyBy('slug');

        // Buildings
        $buildingItems = [
            [
                'code' => 'BLD-001',
                'name' => 'Concrete Block (6 inch)',
                'description' => 'Standard 6 inch concrete block',
                'unit' => 'unit',
                'base_price' => 850.00,
                'labor_cost' => 150.00,
                'material_cost' => 700.00,
                'specifications' => ['Size: 6x8x16 inches', 'Strength: 2000 PSI'],
            ],
            [
                'code' => 'BLD-002',
                'name' => 'Reinforced Concrete (C25)',
                'description' => 'Ready mix concrete C25 grade',
                'unit' => 'm³',
                'base_price' => 45000.00,
                'labor_cost' => 5000.00,
                'material_cost' => 40000.00,
                'specifications' => ['Grade: C25', 'Slump: 75-100mm'],
            ],
            [
                'code' => 'BLD-003',
                'name' => 'Steel Reinforcement (12mm)',
                'description' => 'High tensile steel reinforcement bar',
                'unit' => 'kg',
                'base_price' => 450.00,
                'labor_cost' => 50.00,
                'material_cost' => 400.00,
                'specifications' => ['Diameter: 12mm', 'Grade: 460N/mm²'],
            ],
        ];

        // Roads
        $roadItems = [
            [
                'code' => 'RD-001',
                'name' => 'Asphalt Concrete (AC-20)',
                'description' => 'Dense graded asphalt concrete',
                'unit' => 'ton',
                'base_price' => 28000.00,
                'labor_cost' => 3000.00,
                'material_cost' => 25000.00,
                'specifications' => ['Grade: AC-20', 'Thickness: 50mm'],
            ],
            [
                'code' => 'RD-002',
                'name' => 'Concrete Kerb',
                'description' => 'Precast concrete kerb stone',
                'unit' => 'm',
                'base_price' => 2500.00,
                'labor_cost' => 500.00,
                'material_cost' => 2000.00,
                'specifications' => ['Height: 150mm', 'Length: 1000mm'],
            ],
            [
                'code' => 'RD-003',
                'name' => 'Base Course (CBR 80%)',
                'description' => 'Crushed stone base course',
                'unit' => 'm³',
                'base_price' => 8500.00,
                'labor_cost' => 1500.00,
                'material_cost' => 7000.00,
                'specifications' => ['CBR: 80%', 'Thickness: 200mm'],
            ],
        ];

        // Water Systems
        $waterItems = [
            [
                'code' => 'WTR-001',
                'name' => 'PVC Pipe (100mm)',
                'description' => 'Class 4 PVC water pipe',
                'unit' => 'm',
                'base_price' => 2500.00,
                'labor_cost' => 500.00,
                'material_cost' => 2000.00,
                'specifications' => ['Diameter: 100mm', 'Pressure: 10 bar'],
            ],
            [
                'code' => 'WTR-002',
                'name' => 'Water Treatment Plant',
                'description' => 'Small scale water treatment facility',
                'unit' => 'unit',
                'base_price' => 2500000.00,
                'labor_cost' => 500000.00,
                'material_cost' => 2000000.00,
                'specifications' => ['Capacity: 50,000 L/day', 'Type: Reverse Osmosis'],
            ],
        ];

        // Storage Tanks
        $tankItems = [
            [
                'code' => 'TNK-001',
                'name' => 'Steel Water Tank (10,000L)',
                'description' => 'Galvanized steel water storage tank',
                'unit' => 'unit',
                'base_price' => 450000.00,
                'labor_cost' => 50000.00,
                'material_cost' => 400000.00,
                'specifications' => ['Capacity: 10,000L', 'Material: Galvanized Steel'],
            ],
            [
                'code' => 'TNK-002',
                'name' => 'Concrete Tank (50,000L)',
                'description' => 'Reinforced concrete storage tank',
                'unit' => 'unit',
                'base_price' => 1800000.00,
                'labor_cost' => 300000.00,
                'material_cost' => 1500000.00,
                'specifications' => ['Capacity: 50,000L', 'Reinforced Concrete'],
            ],
        ];

        // Parks & Recreation
        $parkItems = [
            [
                'code' => 'PRK-001',
                'name' => 'Playground Equipment',
                'description' => 'Complete playground set with safety surfacing',
                'unit' => 'unit',
                'base_price' => 850000.00,
                'labor_cost' => 100000.00,
                'material_cost' => 750000.00,
                'specifications' => ['Age Range: 2-12 years', 'Safety Standard: ASTM'],
            ],
            [
                'code' => 'PRK-002',
                'name' => 'Park Benches',
                'description' => 'Concrete and steel park benches',
                'unit' => 'unit',
                'base_price' => 45000.00,
                'labor_cost' => 5000.00,
                'material_cost' => 40000.00,
                'specifications' => ['Material: Concrete & Steel', 'Length: 1800mm'],
            ],
        ];

        // Power & Electrical
        $powerItems = [
            [
                'code' => 'PWR-001',
                'name' => 'Solar Panel (320W)',
                'description' => 'Monocrystalline solar panel',
                'unit' => 'unit',
                'base_price' => 85000.00,
                'labor_cost' => 10000.00,
                'material_cost' => 75000.00,
                'specifications' => ['Power: 320W', 'Type: Monocrystalline'],
            ],
            [
                'code' => 'PWR-002',
                'name' => 'Transformer (500kVA)',
                'description' => 'Distribution transformer',
                'unit' => 'unit',
                'base_price' => 2500000.00,
                'labor_cost' => 500000.00,
                'material_cost' => 2000000.00,
                'specifications' => ['Rating: 500kVA', 'Type: Oil-filled'],
            ],
        ];

        $allItems = [
            'buildings' => $buildingItems,
            'roads-infrastructure' => $roadItems,
            'water-systems' => $waterItems,
            'storage-tanks' => $tankItems,
            'parks-recreation' => $parkItems,
            'power-electrical' => $powerItems,
        ];

        foreach ($allItems as $categorySlug => $items) {
            $category = $categories[$categorySlug] ?? null;
            if (!$category) continue;

            foreach ($items as $item) {
                $item['category_id'] = $category->id;
                $item['last_updated'] = now()->subDays(rand(1, 30));
                $item['is_active'] = true;
                PriceBookItem::create($item);
            }
        }
    }
}
