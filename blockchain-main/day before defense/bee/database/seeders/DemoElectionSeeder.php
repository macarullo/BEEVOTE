<?php

namespace Database\Seeders;

use App\Models\Election;
use App\Models\Candidate;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoElectionSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure we have an admin
        $admin = User::where('role', 'admin')->first();
        if (!$admin) {
            $admin = User::create([
                'name' => 'Admin User',
                'email' => 'admin@cspc.edu.ph',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'status' => 'active',
                'auth_method' => 'email',
                'email_verified_at' => now(),
            ]);
        }

        // Ensure we have a comelec user
        $comelec = User::where('role', 'comelec')->first();
        if (!$comelec) {
            User::create([
                'name' => 'Comelec User',
                'email' => 'comelec@cspc.edu.ph',
                'password' => Hash::make('password'),
                'role' => 'comelec',
                'status' => 'active',
                'auth_method' => 'email',
                'email_verified_at' => now(),
            ]);
        }

        // 1. Create the Main Election
        $election = Election::create([
            'title' => 'CSPC University Student Council 2026',
            'description' => 'The premier annual university-wide election for the University Student Council and departmental College Representatives. This election is anchored to the BeeVote blockchain ecosystem.',
            'status' => 'active',
            'start_date' => now(),
            'end_date' => now()->addDays(7),
            'created_by' => $admin->id,
        ]);

        // 2. Add Universal Candidates (President, VP)
        $universalCandidates = [
            ['name' => 'Dr. Arvin De Lima', 'position' => 'President', 'college' => null, 'partylist' => 'Innovate CSPC'],
            ['name' => 'Engr. Sarah Gomez', 'position' => 'President', 'college' => null, 'partylist' => 'United Student Alliance'],
            ['name' => 'Mark Anthony Cruz', 'position' => 'Vice President', 'college' => null, 'partylist' => 'Innovate CSPC'],
            ['name' => 'Elena Rodriguez', 'position' => 'Vice President', 'college' => null, 'partylist' => 'United Student Alliance'],
        ];

        foreach ($universalCandidates as $data) {
            Candidate::create(array_merge($data, [
                'election_id' => $election->id,
                'course' => 'University Wide',
                'bio' => 'Dedicated to excellence and student-centered leadership in the digital age.',
                'is_locked' => true,
                'created_by' => $admin->id
            ]));
        }

        // 3. Add College Representatives (3 per college to test the "Vote for 2" logic)
        $colleges = [
            'CCS' => 'College of Computer Studies',
            'CHS' => 'College of Health and Science',
            'CEA' => 'College of Engineering and Architecture',
            'CAS' => 'College of Arts and Sciences',
            'CTDE' => 'College of Technological and Developmental Education',
            'CTHBM' => 'College of Tourism, Hospitality, and Business Management',
        ];

        foreach ($colleges as $code => $name) {
            for ($i = 1; $i <= 3; $i++) {
                Candidate::create([
                    'election_id' => $election->id,
                    'name' => "{$code} Representative Candidate {$i}",
                    'position' => 'College Representative',
                    'college' => $code,
                    'course' => "{$code} Department",
                    'partylist' => rand(0, 1) ? 'Innovate CSPC' : 'United Student Alliance',
                    'bio' => "Fighting for the welfare of {$name} students. Together we achieve more.",
                    'is_locked' => true,
                    'created_by' => $admin->id
                ]);
            }
        }
        
        // 4. Create Demo Voters for each college
        foreach ($colleges as $code => $name) {
             User::create([
                'name' => "{$code} Student Voter",
                'email' => strtolower($code) . "@my.cspc.edu.ph",
                'password' => Hash::make('password'),
                'role' => 'voter',
                'college' => $code,
                'status' => 'active',
                'auth_method' => 'email',
                'voter_hash' => hash('sha256', strtolower($code) . "@my.cspc.edu.ph" . 'SECRET_SALT'),
                'email_verified_at' => now(),
            ]);
        }
    }
}
