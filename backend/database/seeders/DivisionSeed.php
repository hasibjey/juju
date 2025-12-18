<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DivisionSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $divisions = [
            ['name' => 'Dhaka'],
            ['name' => 'Chattogram'],
            ['name' => 'Khulna'],
            ['name' => 'Barishal'],
            ['name' => 'Sylhet'],
            ['name' => 'Rajshahi'],
            ['name' => 'Rangpur'],
            ['name' => 'Mymensingh'],
        ];

        foreach ($divisions as $division) {
            DB::table('divisions')->insert($division);
        }
    }
}
