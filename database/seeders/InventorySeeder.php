<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Inventory;
use Carbon\Carbon;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        Inventory::insert([
            [
                'item_name'   => 'Dry Cat Food',
                'category'    => 'Food',
                'quantity'    => 25,
                'unit'        => 'kg',
                'expiry_date' => now()->addMonths(6),
                'created_at'  => Carbon::now()->subMonths(3),
                'updated_at'  => Carbon::now()->subMonths(1),
            ],
            [
                'item_name'   => 'Dog Vaccines',
                'category'    => 'Medical Supplies',
                'quantity'    => 8,
                'unit'        => 'vials',
                'expiry_date' => now()->addMonths(3),
                'created_at'  => Carbon::now()->subMonths(2),
                'updated_at'  => Carbon::now()->subDays(10),
            ],
            [
                'item_name'   => 'Flea Shampoo',
                'category'    => 'Grooming',
                'quantity'    => 4,
                'unit'        => 'bottles',
                'expiry_date' => now()->addMonths(12),
                'created_at'  => Carbon::now()->subMonths(4),
                'updated_at'  => Carbon::now()->subMonths(2),
            ],
            [
                'item_name'   => 'Cleaning Disinfectant',
                'category'    => 'Cleaning Supplies',
                'quantity'    => 15,
                'unit'        => 'liters',
                'expiry_date' => null,
                'created_at'  => Carbon::now()->subMonths(6),
                'updated_at'  => Carbon::now()->subMonths(3),
            ],
            [
                'item_name'   => 'Pet Carriers',
                'category'    => 'Equipment',
                'quantity'    => 3,
                'unit'        => 'units',
                'expiry_date' => null,
                'created_at'  => Carbon::now()->subMonths(8),
                'updated_at'  => Carbon::now()->subMonths(5),
            ],
        ]);
    }
}
