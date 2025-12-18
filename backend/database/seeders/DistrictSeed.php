<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DistrictSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $districts = [
            // Dhaka Division
            ['division_id' => 1, 'name' => 'Dhaka'],
            ['division_id' => 1, 'name' => 'Faridpur'],
            ['division_id' => 1, 'name' => 'Gazipur'],
            ['division_id' => 1, 'name' => 'Gopalganj'],
            ['division_id' => 1, 'name' => 'Kishoreganj'],
            ['division_id' => 1, 'name' => 'Madaripur'],
            ['division_id' => 1, 'name' => 'Manikganj'],
            ['division_id' => 1, 'name' => 'Munshiganj'],
            ['division_id' => 1, 'name' => 'Narayanganj'],
            ['division_id' => 1, 'name' => 'Narsingdi'],
            ['division_id' => 1, 'name' => 'Rajbari'],
            ['division_id' => 1, 'name' => 'Shariatpur'],
            ['division_id' => 1, 'name' => 'Tangail'],
            // Chattogram Division
            ['division_id' => 2, 'name' => 'Bandarban'],
            ['division_id' => 2, 'name' => 'Brahmanbaria'],
            ['division_id' => 2, 'name' => 'Chandpur'],
            ['division_id' => 2, 'name' => 'Chattogram'],
            ['division_id' => 2, 'name' => 'Cumilla'],
            ['division_id' => 2, 'name' => 'Cox\'s Bazar'],
            ['division_id' => 2, 'name' => 'Feni'],
            ['division_id' => 2, 'name' => 'Khagrachari'],
            ['division_id' => 2, 'name' => 'Lakshmipur'],
            ['division_id' => 2, 'name' => 'Noakhali'],
            ['division_id' => 2, 'name' => 'Rangamati'],

            // Khulna Division
            ['division_id' => 3, 'name' => 'Bagerhat'],
            ['division_id' => 3, 'name' => 'Chuadanga'],
            ['division_id' => 3, 'name' => 'Jashore'],
            ['division_id' => 3, 'name' => 'Jhenaidah'],
            ['division_id' => 3, 'name' => 'Khulna'],
            ['division_id' => 3, 'name' => 'Kushtia'],
            ['division_id' => 3, 'name' => 'Magura'],
            ['division_id' => 3, 'name' => 'Meherpur'],
            ['division_id' => 3, 'name' => 'Narail'],
            ['division_id' => 3, 'name' => 'Satkhira'],
            // Barishal Division
            ['division_id' => 4, 'name' => 'Barguna'],
            ['division_id' => 4, 'name' => 'Barishal'],
            ['division_id' => 4, 'name' => 'Bhola'],
            ['division_id' => 4, 'name' => 'Jhalokati'],
            ['division_id' => 4, 'name' => 'Patuakhali'],
            ['division_id' => 4, 'name' => 'Pirojpur'],
            // Sylhet Division
            ['division_id' => 5, 'name' => 'Habiganj'],
            ['division_id' => 5, 'name' => 'Moulvibazar'],
            ['division_id' => 5, 'name' => 'Sunamganj'],
            ['division_id' => 5, 'name' => 'Sylhet'],
            // Rajshahi Division
            ['division_id' => 6, 'name' => 'Bogra'],
            ['division_id' => 6, 'name' => 'Joypurhat'],
            ['division_id' => 6, 'name' => 'Naogaon'],
            ['division_id' => 6, 'name' => 'Natore'],
            ['division_id' => 6, 'name' => 'Chapainawabganj'],
            ['division_id' => 6, 'name' => 'Pabna'],
            ['division_id' => 6, 'name' => 'Rajshahi'],
            ['division_id' => 6, 'name' => 'Sirajganj'],
            // Rangpur Division
            ['division_id' => 7, 'name' => 'Dinajpur'],
            ['division_id' => 7, 'name' => 'Gaibandha'],
            ['division_id' => 7, 'name' => 'Kurigram'],
            ['division_id' => 7, 'name' => 'Lalmonirhat'],
            ['division_id' => 7, 'name' => 'Nilphamari'],
            ['division_id' => 7, 'name' => 'Panchagarh'],
            ['division_id' => 7, 'name' => 'Rangpur'],
            ['division_id' => 7, 'name' => 'Thakurgaon'],
            // Mymensingh Division
            ['division_id' => 8, 'name' => 'Jamalpur'],
            ['division_id' => 8, 'name' => 'Mymensingh'],
            ['division_id' => 8, 'name' => 'Netrokona'],
            ['division_id' => 8, 'name' => 'Sherpur'],
        ];

        foreach ($districts as $district) {
            DB::table('districts')->insert($district);
        }
    }
}
