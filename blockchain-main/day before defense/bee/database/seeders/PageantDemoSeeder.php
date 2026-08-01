<?php

namespace Database\Seeders;

use App\Models\Election;
use App\Models\Candidate;
use App\Models\PageantCriteria;
use App\Models\PageantScore;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PageantDemoSeeder extends Seeder
{
    public function run(): void
    {
        // ── 1. Create Judge Accounts ───────────────────────────────
        $judges = [];
        $judgeData = [
            ['name' => 'Judge Maria Santos', 'email' => 'judge1@my.cspc.edu.ph'],
            ['name' => 'Judge Ramon Cruz',   'email' => 'judge2@my.cspc.edu.ph'],
            ['name' => 'Judge Elena Reyes',  'email' => 'judge3@my.cspc.edu.ph'],
        ];

        foreach ($judgeData as $data) {
            $judges[] = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name'              => $data['name'],
                    'role'              => 'judge',
                    'status'            => 'active',
                    'auth_method'       => 'email',
                    'password'          => Hash::make('password'),
                    'email_verified_at' => now(),
                    'voter_hash'        => hash('sha256', $data['email'] . config('voting.voter_secret', 'secret')),
                ]
            );
        }

        // ── 2. Create Pageant Election ─────────────────────────────
        $comelec = User::where('role', 'comelec')->first() ?? User::where('role', 'admin')->first();

        $election = Election::updateOrCreate(
            ['title' => 'CSPC Pageant 2026 — Demo'],
            [
                'type'        => 'pageant',
                'description' => 'Campus pageant competition for the 2026 academic year.',
                'status'      => 'active',
                'start_date'  => now(),
                'end_date'    => now()->addDays(3),
                'created_by'  => $comelec?->id ?? 1,
            ]
        );

        // ── 3. Create Judging Segments ───────────
        $segmentsData = [
            ['name' => 'Pre-Pageant', 'weight' => 40],
            ['name' => 'Talent Segment', 'weight' => 30],
            ['name' => 'Final Night', 'weight' => 30],
        ];

        $segments = [];
        foreach ($segmentsData as $s) {
            $segments[$s['name']] = \App\Models\PageantSegment::updateOrCreate(
                ['election_id' => $election->id, 'name' => $s['name']],
                ['weight' => $s['weight'], 'sort_order' => count($segments)]
            );
        }

        // ── 4. Create Judging Criteria with Segments ───────────
        $criteriaData = [
            ['segment' => 'Pre-Pageant', 'name' => 'Poise & Bearing', 'weight' => 40],
            ['segment' => 'Pre-Pageant', 'name' => 'Swimwear Presentation', 'weight' => 60],
            
            ['segment' => 'Talent Segment', 'name' => 'Talent Execution', 'weight' => 50],
            ['segment' => 'Talent Segment', 'name' => 'Stage Presence', 'weight' => 30],
            ['segment' => 'Talent Segment', 'name' => 'Costume & Presentation', 'weight' => 20],

            ['segment' => 'Final Night', 'name' => 'Evening Gown', 'weight' => 30],
            ['segment' => 'Final Night', 'name' => 'Intelligence', 'weight' => 30],
            ['segment' => 'Final Night', 'name' => 'Talent', 'weight' => 25],
            ['segment' => 'Final Night', 'name' => 'Question & Answer', 'weight' => 15],
        ];

        $criteria = [];
        foreach ($criteriaData as $c) {
            $criteria[] = PageantCriteria::updateOrCreate(
                [
                    'election_id' => $election->id, 
                    'segment_id' => $segments[$c['segment']]->id,
                    'name' => $c['name']
                ],
                [
                    'segment' => $c['segment'],
                    'weight' => $c['weight']
                ]
            );
        }

        // ── 4. Create Candidates ───────────────────────────────────
        $candidateData = [
            ['name' => 'Sofia Dela Cruz',   'position' => 'Miss CSPC', 'course' => 'BS Computer Science',    'photo' => 'candidates/pageant_sofia.png'],
            ['name' => 'Isabella Reyes',    'position' => 'Miss CSPC', 'course' => 'BS Information Technology', 'photo' => 'candidates/pageant_isabella.png'],
            ['name' => 'Camille Santos',    'position' => 'Miss CSPC', 'course' => 'BS Education',            'photo' => 'candidates/pageant_camille.png'],
            ['name' => 'Andrea Villanueva', 'position' => 'Miss CSPC', 'course' => 'BS Nursing',              'photo' => 'candidates/pageant_andrea.png'],
        ];

        $candidates = [];
        foreach ($candidateData as $idx => $c) {
            $candidates[] = Candidate::updateOrCreate(
                ['election_id' => $election->id, 'name' => $c['name']],
                [
                    'position'      => $c['position'],
                    'course'        => $c['course'],
                    'photo_path'    => $c['photo'],
                    'display_order' => $idx + 1,
                    'is_locked'     => false,
                    'created_by'    => $comelec?->id ?? 1,
                ]
            );
        }

        // ── 5. Seed Sample Scores from 2 Judges ───────────────────
        // Scores out of 100 per criteria
        $sampleScores = [
            // Judge 1 scores
            0 => [
                0 => [88, 92, 85, 90], // candidate 1: beauty, intel, talent, qa
                1 => [75, 80, 78, 82],
                2 => [91, 88, 94, 87],
                3 => [70, 75, 72, 68],
            ],
            // Judge 2 scores  
            1 => [
                0 => [90, 88, 87, 92],
                1 => [78, 82, 76, 80],
                2 => [89, 91, 93, 88],
                3 => [72, 70, 74, 71],
            ],
        ];

        foreach ([0, 1] as $judgeIdx) {
            foreach ($candidates as $candIdx => $candidate) {
                foreach ($criteria as $critIdx => $criterion) {
                    $score = $sampleScores[$judgeIdx][$candIdx][$critIdx] ?? 80;

                    PageantScore::updateOrCreate(
                        [
                            'election_id'  => $election->id,
                            'candidate_id' => $candidate->id,
                            'judge_id'     => $judges[$judgeIdx]->id,
                            'criteria_id'  => $criterion->id,
                        ],
                        ['score' => $score]
                    );
                }
            }
        }

        $this->command->info('✅ Pageant Demo seeded successfully!');
        $this->command->info('');
        $this->command->info('   JUDGE ACCOUNTS (password: password)');
        foreach ($judges as $j) {
            $this->command->info("   → {$j->email}");
        }
        $this->command->info('');
        $this->command->info("   PAGEANT ELECTION: {$election->title} (ID: {$election->id})");
        $this->command->info("   CANDIDATES: " . count($candidates));
        $this->command->info("   CRITERIA: " . count($criteria) . " (Total weight: 100%)");
    }
}
