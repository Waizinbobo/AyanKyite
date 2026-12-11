<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Table;

class TableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tables = [
            [
                'name' => 'Table 1',
                'number' => 1,
                'seats' => 4,
                'status' => 'available',
                'location' => 'Indoor',
                'description' => 'Standard indoor table near the window',
                'is_active' => true
            ],
            [
                'name' => 'Table 2',
                'number' => 2,
                'seats' => 6,
                'status' => 'occupied',
                'location' => 'Indoor',
                'description' => 'Large table for groups',
                'is_active' => true
            ],
            [
                'name' => 'VIP Table 1',
                'number' => 3,
                'seats' => 4,
                'status' => 'reserved',
                'location' => 'Window',
                'description' => 'Premium window seat with city view',
                'is_active' => true
            ],
            [
                'name' => 'Outdoor Table 1',
                'number' => 4,
                'seats' => 4,
                'status' => 'available',
                'location' => 'Outdoor',
                'description' => 'Garden view outdoor seating',
                'is_active' => true
            ],
            [
                'name' => 'Bar Table 1',
                'number' => 5,
                'seats' => 2,
                'status' => 'available',
                'location' => 'Bar',
                'description' => 'Intimate bar seating',
                'is_active' => true
            ],
            [
                'name' => 'Private Room 1',
                'number' => 6,
                'seats' => 8,
                'status' => 'maintenance',
                'location' => 'Private',
                'description' => 'Private dining room for special occasions',
                'is_active' => true
            ],
            [
                'name' => 'Table 7',
                'number' => 7,
                'seats' => 4,
                'status' => 'available',
                'location' => 'Indoor',
                'description' => 'Central indoor table',
                'is_active' => true
            ],
            [
                'name' => 'Outdoor Table 2',
                'number' => 8,
                'seats' => 6,
                'status' => 'reserved',
                'location' => 'Outdoor',
                'description' => 'Large outdoor table with umbrella',
                'is_active' => true
            ]
        ];

        foreach ($tables as $tableData) {
            Table::create($tableData);
        }
    }
}
