<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::all()->keyBy('slug');

        $projects = [
            [
                'name' => 'New Primary School Complex',
                'description' => 'Construction of a 12-classroom primary school with administrative block',
                'project_code' => 'PRJ-2024-001',
                'category_slug' => 'buildings',
                'status' => 'active',
                'location' => 'Abuja Central District',
                'region' => 'FCT',
                'latitude' => 9.0765,
                'longitude' => 7.3986,
                'budget' => 45000000.00,
                'actual_cost' => 18000000.00,
                'progress_percentage' => 65,
                'start_date' => '2024-01-15',
                'planned_end_date' => '2024-08-15',
                'contractor' => 'BuildCorp Nigeria Ltd',
                'consultant' => 'ArchTech Associates',
                'ministry' => 'Ministry of Education',
            ],
            [
                'name' => 'Lagos-Ibadan Expressway Rehabilitation',
                'description' => 'Complete rehabilitation of 127km Lagos-Ibadan expressway',
                'project_code' => 'PRJ-2024-002',
                'category_slug' => 'roads-infrastructure',
                'status' => 'active',
                'location' => 'Lagos to Ibadan',
                'region' => 'Southwest',
                'latitude' => 6.5244,
                'longitude' => 3.3792,
                'budget' => 1500000000.00,
                'actual_cost' => 950000000.00,
                'progress_percentage' => 80,
                'start_date' => '2023-06-01',
                'planned_end_date' => '2024-12-31',
                'contractor' => 'Julius Berger Nigeria',
                'consultant' => 'Highway Consultants Ltd',
                'ministry' => 'Ministry of Works',
            ],
            [
                'name' => 'Rural Water Supply Project',
                'description' => 'Installation of boreholes and water distribution network in 15 rural communities',
                'project_code' => 'PRJ-2024-003',
                'category_slug' => 'water-systems',
                'status' => 'planning',
                'location' => 'Kaduna State',
                'region' => 'Northwest',
                'latitude' => 10.5200,
                'longitude' => 7.4383,
                'budget' => 85000000.00,
                'actual_cost' => 0.00,
                'progress_percentage' => 0,
                'start_date' => '2024-03-01',
                'planned_end_date' => '2024-11-30',
                'contractor' => 'AquaTech Solutions',
                'consultant' => 'Water Resources Consultants',
                'ministry' => 'Ministry of Water Resources',
            ],
            [
                'name' => 'Community Water Storage Tanks',
                'description' => 'Construction of 5 elevated water storage tanks with 50,000L capacity each',
                'project_code' => 'PRJ-2024-004',
                'category_slug' => 'storage-tanks',
                'status' => 'active',
                'location' => 'Plateau State',
                'region' => 'North Central',
                'latitude' => 9.9309,
                'longitude' => 8.8921,
                'budget' => 25000000.00,
                'actual_cost' => 12000000.00,
                'progress_percentage' => 45,
                'start_date' => '2024-02-01',
                'planned_end_date' => '2024-07-31',
                'contractor' => 'SteelTank Construction',
                'consultant' => 'Infrastructure Consultants',
                'ministry' => 'Ministry of Water Resources',
            ],
            [
                'name' => 'Central Park Development',
                'description' => 'Development of 25-acre central park with playground, walking trails, and recreational facilities',
                'project_code' => 'PRJ-2024-005',
                'category_slug' => 'parks-recreation',
                'status' => 'active',
                'location' => 'Port Harcourt',
                'region' => 'South South',
                'latitude' => 4.8156,
                'longitude' => 7.0498,
                'budget' => 75000000.00,
                'actual_cost' => 35000000.00,
                'progress_percentage' => 55,
                'start_date' => '2024-01-01',
                'planned_end_date' => '2024-10-31',
                'contractor' => 'GreenSpace Developers',
                'consultant' => 'Landscape Architects Ltd',
                'ministry' => 'Ministry of Environment',
            ],
            [
                'name' => 'Solar Power Installation',
                'description' => 'Installation of 500kW solar power system for government buildings',
                'project_code' => 'PRJ-2024-006',
                'category_slug' => 'power-electrical',
                'status' => 'completed',
                'location' => 'Kano State',
                'region' => 'Northwest',
                'latitude' => 12.0022,
                'longitude' => 8.5920,
                'budget' => 180000000.00,
                'actual_cost' => 175000000.00,
                'progress_percentage' => 100,
                'start_date' => '2023-09-01',
                'planned_end_date' => '2024-02-29',
                'actual_end_date' => '2024-02-25',
                'contractor' => 'SolarTech Nigeria',
                'consultant' => 'Energy Consultants Ltd',
                'ministry' => 'Ministry of Power',
            ],
            [
                'name' => 'Health Center Construction',
                'description' => 'Construction of rural health center with 20-bed capacity',
                'project_code' => 'PRJ-2024-007',
                'category_slug' => 'buildings',
                'status' => 'on_hold',
                'location' => 'Enugu State',
                'region' => 'Southeast',
                'latitude' => 6.4413,
                'longitude' => 7.4988,
                'budget' => 65000000.00,
                'actual_cost' => 25000000.00,
                'progress_percentage' => 35,
                'start_date' => '2023-11-01',
                'planned_end_date' => '2024-06-30',
                'contractor' => 'MediBuild Construction',
                'consultant' => 'Health Infrastructure Consultants',
                'ministry' => 'Ministry of Health',
                'notes' => 'Project on hold due to funding constraints',
            ],
            [
                'name' => 'Bridge Construction Project',
                'description' => 'Construction of 200m bridge over River Niger',
                'project_code' => 'PRJ-2024-008',
                'category_slug' => 'roads-infrastructure',
                'status' => 'planning',
                'location' => 'Niger State',
                'region' => 'North Central',
                'latitude' => 9.6008,
                'longitude' => 6.5577,
                'budget' => 850000000.00,
                'actual_cost' => 0.00,
                'progress_percentage' => 0,
                'start_date' => '2024-06-01',
                'planned_end_date' => '2026-12-31',
                'contractor' => 'BridgeBuild International',
                'consultant' => 'Structural Engineers Ltd',
                'ministry' => 'Ministry of Works',
            ],
        ];

        foreach ($projects as $project) {
            $category = $categories[$project['category_slug']] ?? null;
            if (!$category) continue;

            unset($project['category_slug']);
            $project['category_id'] = $category->id;
            
            Project::create($project);
        }
    }
}
