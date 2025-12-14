<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admission;

class AdmissionSeeder extends Seeder
{
    public function run(): void
    {
        // Create sample admission with the exact data from your image
        Admission::create([
            'unit' => 'UNIT A',
            'gst_roll' => '100002',
            'candidate_name' => 'SUMAYA RAHMAN OISHY',
            'father_name' => 'NOLMUHUZUR RAHMAN',
            'mother_name' => 'PANJIN RAHMAN',
            'quota' => 'FFQ-GC',
            'pending_bills' => [
                ['bill_no' => '1000023', 'amount' => 500]
            ],
            'paid_bills' => [
                ['bill_no' => '1000022', 'amount' => 1000]
            ],
            'subject_choices' => [
                ['subject' => 'Mathematics', 'choice' => 1],
                ['subject' => 'Management', 'choice' => 4],
                ['subject' => 'Social Work', 'choice' => 6],
                ['subject' => 'Fisheries', 'choice' => 5],
                ['subject' => 'Computer Science and Engineering', 'choice' => 2],
                ['subject' => 'Electrical and Electronics Engineering', 'choice' => 3],
            ],
            'payment_instructions' => 'Pay your bill using DBBL, Mobile banking (Rocket). Please visit "Payment Instruction" page on the website for detail instruction.',
        ]);

        // Create additional dummy records
        Admission::factory()->count(9)->create();
    }
}