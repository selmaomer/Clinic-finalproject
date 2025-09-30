<?php

namespace Database\Seeders;

use App\Models\Major;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class MajorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $majors = [
             ['name' => 'Medicine (MBBS/MD)', 'image' => 'medicine.jpg'],
            ['name' => 'Surgery', 'image' => 'surgery.jpg'],
            ['name' => 'Internal Medicine', 'image' => 'internal-medicine.jpg'],
            ['name' => 'Pediatrics', 'image' => 'pediatrics.jpg'],
            ['name' => 'Obstetrics and Gynecology', 'image' => 'obgyn.jpg'],
            ['name' => 'Cardiology', 'image' => 'cardiology.jpg'],
            ['name' => 'Neurology', 'image' => 'neurology.jpg'],
            ['name' => 'Psychiatry', 'image' => 'psychiatry.jpg'],
            ['name' => 'Anesthesiology', 'image' => 'anesthesiology.jpg'],
            ['name' => 'Radiology', 'image' => 'radiology.jpg'],
            ['name' => 'Pathology', 'image' => 'pathology.jpg'],
            ['name' => 'Dermatology', 'image' => 'dermatology.jpg'],
            ['name' => 'Orthopedics', 'image' => 'orthopedics.jpg'],
            ['name' => 'Ophthalmology', 'image' => 'ophthalmology.jpg'],
            ['name' => 'Otolaryngology (ENT)', 'image' => 'ent.jpg'],
            ['name' => 'Urology', 'image' => 'urology.jpg'],
            ['name' => 'Emergency Medicine', 'image' => 'emergency-medicine.jpg'],
            ['name' => 'Family Medicine', 'image' => 'family-medicine.jpg'],
            
        ];
        //Major::insert($majors);
        foreach ($majors as $major) {
            Major::create($major);
        }
    }
}
