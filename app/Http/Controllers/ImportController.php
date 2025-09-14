<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\PriceBookItem;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ImportController extends Controller
{
    public function index(): View
    {
        return view('dashboard.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,xlsx,xls',
            'type' => 'required|in:projects,price_book,categories',
        ]);

        $file = $request->file('file');
        $type = $request->input('type');
        
        try {
            if ($type === 'categories') {
                $this->importCategories($file);
            } elseif ($type === 'price_book') {
                $this->importPriceBookItems($file);
            } elseif ($type === 'projects') {
                $this->importProjects($file);
            }

            return redirect()->back()->with('success', 'تم استيراد البيانات بنجاح');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'حدث خطأ أثناء الاستيراد: ' . $e->getMessage());
        }
    }

    private function importCategories($file)
    {
        // Simple CSV import for categories
        $data = $this->readCsvFile($file);
        
        foreach ($data as $row) {
            Category::create([
                'name' => $row[0] ?? '',
                'slug' => \Str::slug($row[0] ?? ''),
                'description' => $row[1] ?? '',
                'color' => $row[2] ?? '#3b82f6',
                'is_active' => true,
            ]);
        }
    }

    private function importPriceBookItems($file)
    {
        $data = $this->readCsvFile($file);
        
        foreach ($data as $row) {
            $category = Category::where('name', $row[0])->first();
            if ($category) {
                PriceBookItem::create([
                    'category_id' => $category->id,
                    'code' => $row[1] ?? '',
                    'name' => $row[2] ?? '',
                    'description' => $row[3] ?? '',
                    'unit' => $row[4] ?? '',
                    'base_price' => $row[5] ?? 0,
                    'labor_cost' => $row[6] ?? 0,
                    'material_cost' => $row[7] ?? 0,
                    'equipment_cost' => $row[8] ?? 0,
                    'last_updated' => now(),
                    'is_active' => true,
                ]);
            }
        }
    }

    private function importProjects($file)
    {
        $data = $this->readCsvFile($file);
        
        foreach ($data as $row) {
            $category = Category::where('name', $row[4])->first();
            if ($category) {
                Project::create([
                    'name' => $row[0] ?? '',
                    'description' => $row[1] ?? '',
                    'project_code' => $row[2] ?? '',
                    'category_id' => $category->id,
                    'status' => $row[3] ?? 'planning',
                    'location' => $row[5] ?? '',
                    'region' => $row[6] ?? '',
                    'budget' => $row[7] ?? 0,
                    'actual_cost' => $row[8] ?? 0,
                    'progress_percentage' => $row[9] ?? 0,
                    'contractor' => $row[10] ?? '',
                    'consultant' => $row[11] ?? '',
                    'ministry' => $row[12] ?? '',
                ]);
            }
        }
    }

    private function readCsvFile($file)
    {
        $data = [];
        $handle = fopen($file->getRealPath(), 'r');
        
        // Skip header row
        fgetcsv($handle);
        
        while (($row = fgetcsv($handle)) !== false) {
            $data[] = $row;
        }
        
        fclose($handle);
        return $data;
    }
}
