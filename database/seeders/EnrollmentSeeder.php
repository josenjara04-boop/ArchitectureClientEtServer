<?php

namespace Database\Seeders;

use App\Models\Enrollment;
use Illuminate\Database\Seeder;

class EnrollmentSeeder extends Seeder
{
    public function run(): void
    {
        $enrollments = [
            ['etudiant_id' => 1, 'cours_id' => 1, 'date_inscription' => '2026-09-01', 'status' => 'active',  'payment_status' => 'paid',   'note' => 15.50],
            ['etudiant_id' => 1, 'cours_id' => 2, 'date_inscription' => '2026-09-02', 'status' => 'pending', 'payment_status' => 'unpaid', 'note' => null],
            ['etudiant_id' => 2, 'cours_id' => 3, 'date_inscription' => '2026-09-03', 'status' => 'active',  'payment_status' => 'paid',   'note' => 12.00],
            ['etudiant_id' => 3, 'cours_id' => 1, 'date_inscription' => '2026-09-04', 'status' => 'pending', 'payment_status' => 'unpaid', 'note' => null],
            ['etudiant_id' => 3, 'cours_id' => 5, 'date_inscription' => '2026-09-05', 'status' => 'pending', 'payment_status' => 'unpaid', 'note' => null],
            ['etudiant_id' => 4, 'cours_id' => 4, 'date_inscription' => '2026-09-06', 'status' => 'active',  'payment_status' => 'paid',   'note' => 17.25],
        ];

        foreach ($enrollments as $e) {
            Enrollment::create($e);
        }
    }
}
