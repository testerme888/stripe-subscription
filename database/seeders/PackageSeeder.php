<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Package::insert([
            ['name' => 'Basic', 'price' => 10],
            ['name' => 'Standard', 'price' => 30],
            ['name' => 'Premium', 'price' => 100],
        ]);
    }
}
