<?php

namespace Database\Seeders;

use App\Models\Candidate;
use App\Models\Election;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Create a Demo Admin if not exists
        $admin = User::firstOrCreate(
            ['email' => 'admin@cspc.edu.ph'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'status' => 'active',
                'auth_method' => 'email',
                'email_verified_at' => now(),
            ]
        );

        // 2. Create a Demo Comelec if not exists
        $comelec = User::firstOrCreate(
            ['email' => 'comelec@cspc.edu.ph'],
            [
                'name' => 'Election Commissioner',
                'password' => Hash::make('password'),
                'role' => 'comelec',
                'status' => 'active',
                'auth_method' => 'email',
                'email_verified_at' => now(),
            ]
        );

        // 3. Create a Demo Election
        $election = Election::create([
            'title' => 'Supreme Student Council 2026',
            'description' => 'General elections for the university supreme student council officers.',
            'status' => 'active', // Set to active so it can be seen by voters
            'start_date' => now()->subDays(1),
            'end_date' => now()->addDays(7),
            'created_by' => $comelec->id,
            'started_by' => $comelec->id,
            'started_at' => now()->subDays(1),
        ]);

        // 4. Create 4 Candidates (as requested by panel)
        $candidates = [
            [
                'name' => 'Bongbong Marcos Jr.',
                'course' => 'BS Info Tech',
                'position' => 'President',
                'partylist' => 'UniTeam',
                'bio' => 'Experienced leader with a focus on digital transformation.',
                'display_order' => 1,
            ],
            [
                'name' => 'Leni Robredo',
                'course' => 'BS Computer Science',
                'position' => 'President',
                'partylist' => 'Angat Buhay',
                'bio' => 'Passionate about transparency and community-driven technology.',
                'display_order' => 2,
            ],
            [
                'name' => 'Isko Moreno',
                'course' => 'BS Info Systems',
                'position' => 'President',
                'partylist' => 'Aksyon Demokratiko',
                'bio' => 'Dynamic approach to student welfare and infrastructure.',
                'display_order' => 3,
            ],
            [
                'name' => 'Manny Pacquiao',
                'course' => 'BS Cyber Security',
                'position' => 'President',
                'partylist' => 'PROMDI',
                'bio' => 'Champion of student rights and financial support.',
                'display_order' => 4,
            ],
        ];

        foreach ($candidates as $data) {
            Candidate::create(array_merge($data, [
                'election_id' => $election->id,
                'created_by' => $comelec->id,
                'is_locked' => true,
            ]));
        }

        // 5. Create 3 Demo Voters (with unique hashes)
        $voters = [
            [
                'name' => 'John Paul Caigas',
                'email' => 'johncaigas@my.cspc.edu.ph',
                'voter_hash' => '7d251ca5d70b9b4b901734d54345e9391b3885f6bbd41950c6252021c4789d11',
            ],
            [
                'name' => 'Demo Voter 1',
                'email' => 'voter1@my.cspc.edu.ph',
                'voter_hash' => '2cf24dba5fb0a30e26e83b2ac5b9e29e1b161e5c1fa7425e73043362938b9824',
            ],
            [
                'name' => 'Demo Voter 2',
                'email' => 'voter2@my.cspc.edu.ph',
                'voter_hash' => '4813494d137e1631bba301d5acab6e7bb7aa74ce1185d456565ef51d737677b2',
            ],
        ];

        foreach ($voters as $voterData) {
            User::firstOrCreate(
                ['email' => $voterData['email']],
                [
                    'name' => $voterData['name'],
                    'password' => Hash::make('password'),
                    'role' => 'voter',
                    'status' => 'active',
                    'auth_method' => 'email',
                    'voter_hash' => $voterData['voter_hash'],
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
