<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AdmissionFactory extends Factory
{
    public function definition(): array
    {
        $subjects = [
            'Mathematics',
            'Management',
            'Social Work',
            'Fisheries',
            'Computer Science and Engineering',
            'Electrical and Electronics Engineering',
            'Physics',
            'Chemistry',
            'Biology',
            'Economics'
        ];

        $selectedSubjects = $this->faker->randomElements($subjects, 6);
        
        $subjectChoices = [];
        foreach ($selectedSubjects as $index => $subject) {
            $subjectChoices[] = [
                'subject' => $subject,
                'choice' => $index + 1
            ];
        }

        return [
            'unit' => $this->faker->randomElement(['UNIT A', 'UNIT B', 'UNIT C']),
            'gst_roll' => $this->faker->numerify('######'),
            'candidate_name' => $this->faker->name(),
            'father_name' => $this->faker->name('male'),
            'mother_name' => $this->faker->name('female'),
            'quota' => $this->faker->randomElement(['FFQ-GC', 'FFQ', 'General', 'Tribal', 'Freedom Fighter']),
            'pending_bills' => [
                [
                    'bill_no' => $this->faker->numerify('10000##'),
                    'amount' => $this->faker->numberBetween(300, 700)
                ]
            ],
            'paid_bills' => [
                [
                    'bill_no' => $this->faker->numerify('10000##'),
                    'amount' => $this->faker->numberBetween(800, 1200)
                ]
            ],
            'subject_choices' => $subjectChoices,
            'payment_instructions' => 'Pay your bill using DBBL, Mobile banking (Rocket). Please visit "Payment Instruction" page on the website for detail instruction.',
        ];
    }
}