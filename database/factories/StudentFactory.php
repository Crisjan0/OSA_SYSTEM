<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    protected $model = Student::class;

    public function definition(): array
    {
        $programs = ['BS Information Technology', 'BS Computer Science', 'BS Engineering', 'BS Business Administration', 'BS Nursing', 'BS Education', 'BS Psychology', 'BS Accountancy'];
        $advisers = ['Prof. Santos', 'Prof. Reyes', 'Prof. Cruz', 'Prof. Garcia', 'Prof. Mendoza', 'Prof. Torres', 'Prof. Lopez', 'Prof. Flores'];

        return [
            'student_no' => fake()->unique()->numerify('####-#####'),
            'last_name' => fake()->lastName(),
            'first_name' => fake()->firstName(),
            'middle_name' => fake()->optional()->randomLetter() . '.',
            'program' => fake()->randomElement($programs),
            'year_level' => fake()->numberBetween(1, 5),
            'section' => fake()->randomElement(['A', 'B', 'C', 'D']),
            'contact_number' => fake()->optional()->numerify('09#########'),
            'adviser' => fake()->randomElement($advisers),
        ];
    }
}
