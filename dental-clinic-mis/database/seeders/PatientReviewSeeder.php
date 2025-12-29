<?php

namespace Database\Seeders;

use App\Models\Patient;
use App\Models\PatientReview;
use Illuminate\Database\Seeder;

class PatientReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $patients = Patient::all();

        if ($patients->isEmpty()) {
            $this->command->info('No patients found. Skipping patient review seeding.');
            return;
        }

        $reviews = [
            [
                'patient_id' => $patients->random()->id,
                'rating' => 5,
                'comment' => 'Excellent service! The doctor was very professional and caring. Highly recommend this clinic.',
                'language' => 'en',
                'is_anonymous' => false,
                'reviewed_at' => now()->subDays(rand(1, 30)),
            ],
            [
                'patient_id' => $patients->random()->id,
                'rating' => 4,
                'comment' => 'Good experience overall. Staff was friendly and the treatment was effective.',
                'language' => 'en',
                'is_anonymous' => false,
                'reviewed_at' => now()->subDays(rand(1, 30)),
            ],
            [
                'patient_id' => $patients->random()->id,
                'rating' => 5,
                'comment' => 'Very satisfied with the dental care. Clean facility and modern equipment.',
                'language' => 'en',
                'is_anonymous' => true,
                'reviewed_at' => now()->subDays(rand(1, 30)),
            ],
            [
                'patient_id' => $patients->random()->id,
                'rating' => 3,
                'comment' => 'Average experience. Service was okay but waiting time was a bit long.',
                'language' => 'en',
                'is_anonymous' => false,
                'reviewed_at' => now()->subDays(rand(1, 30)),
            ],
            [
                'patient_id' => $patients->random()->id,
                'rating' => 5,
                'comment' => 'Outstanding care! The team went above and beyond to ensure my comfort.',
                'language' => 'en',
                'is_anonymous' => false,
                'reviewed_at' => now()->subDays(rand(1, 30)),
            ],
            [
                'patient_id' => $patients->random()->id,
                'rating' => 4,
                'comment' => 'Professional staff and good results. Will definitely return for future treatments.',
                'language' => 'en',
                'is_anonymous' => true,
                'reviewed_at' => now()->subDays(rand(1, 30)),
            ],
            [
                'patient_id' => $patients->random()->id,
                'rating' => 2,
                'comment' => 'Not very satisfied. The procedure was painful and communication could be better.',
                'language' => 'en',
                'is_anonymous' => false,
                'reviewed_at' => now()->subDays(rand(1, 30)),
            ],
            [
                'patient_id' => $patients->random()->id,
                'rating' => 5,
                'comment' => 'Amazing clinic! From reception to treatment, everything was perfect.',
                'language' => 'en',
                'is_anonymous' => false,
                'reviewed_at' => now()->subDays(rand(1, 30)),
            ],
            [
                'patient_id' => $patients->random()->id,
                'rating' => 5,
                'comment' => 'هر څه باید سم شی',
                'language' => 'ps',
                'is_anonymous' => false,
                'reviewed_at' => now()->subDays(rand(1, 30)),
            ],
            [
                'patient_id' => $patients->random()->id,
                'rating' => 2,
                'comment' => 'راشه',
                'language' => 'ps',
                'is_anonymous' => false,
                'reviewed_at' => now()->subDays(rand(1, 30)),
            ],
        ];

        foreach ($reviews as $review) {
            PatientReview::create($review);
        }

        $this->command->info('Patient reviews seeded successfully.');
    }
}