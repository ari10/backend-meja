<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FoodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('foods')->insert([
            ['name' => 'Nasi Goreng', 'price' => 15000],
            ['name' => 'Mie Goreng', 'price' => 12000],
            ['name' => 'Ayam Bakar', 'price' => 20000],
            ['name' => 'Es Teh', 'price' => 5000],
        ]);
    }
}
