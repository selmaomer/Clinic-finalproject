<?php
namespace Database\Factories;

use App\Models\Major;
use App\Models\Doctor;
use Illuminate\Database\Eloquent\Factories\Factory;

class DoctorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>*/
     
    public function definition(): array
    {
        return [
            'name'=>$this->faker->name(),
            'phone'=>$this->faker->phoneNumber(),
            'email'=>$this->faker->unique()->safeEmail(),
            'image'=>"default.jpg",
            'major_id'=>Major::get()->random()->id
        ];
    }
}
