<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Electronics',
                'children' => [
                    [
                        'name' => 'Phones',
                        'children' => [
                            ['name' => 'Samsung'],
                            ['name' => 'Apple'],
                            ['name' => 'Xiaomi'],
                        ],
                    ],
                    [
                        'name' => 'Laptops',
                        'children' => [
                            ['name' => 'HP'],
                            ['name' => 'Dell'],
                            ['name' => 'Lenovo'],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'Home Appliances',
                'children' => [
                    [
                        'name' => 'Refrigerators',
                        'children' => [
                            ['name' => 'Samsung'],
                            ['name' => 'LG'],
                        ],
                    ],
                    [
                        'name' => 'Washing Machines',
                        'children' => [
                            ['name' => 'Beko'],
                            ['name' => 'Whirlpool'],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'Accessories',
                'children' => [
                    ['name' => 'Headphones'],
                    ['name' => 'Keyboards'],
                    ['name' => 'Mice'],
                ],
            ],
        ];

        $this->createCategories($categories);
    }

    private function createCategories(array $categories, ?int $parentId = null): void
    {
        foreach ($categories as $category) {
            $children = $category['children'] ?? [];

            $newCategory = Category::create([
                'name' => $category['name'],
                'parent_id' => $parentId,
            ]);

            if (!empty($children)) {
                $this->createCategories($children, $newCategory->id);
            }
        }
    }
}
