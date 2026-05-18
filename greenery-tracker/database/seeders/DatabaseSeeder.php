<?php

namespace Database\Seeders;

use App\Models\EventParticipation;
use App\Models\Organization;
use App\Models\PlantationEvent;
use App\Models\TreeType;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $treeTypes = [
            ['name' => 'Neem', 'description' => 'Fast-growing evergreen tree, excellent for shade.'],
            ['name' => 'Banyan', 'description' => 'Large canopy tree, native to India.'],
            ['name' => 'Mango', 'description' => 'Fruit-bearing tree.'],
            ['name' => 'Peepal', 'description' => 'Sacred fig tree.'],
            ['name' => 'Gulmohar', 'description' => 'Ornamental tree with bright red flowers.'],
            ['name' => 'Teak', 'description' => 'High-quality timber tree.'],
            ['name' => 'Bamboo', 'description' => 'Fast-growing grass tree.'],
            ['name' => 'Oak', 'description' => 'Sturdy hardwood tree.'],
            ['name' => 'Pine', 'description' => 'Coniferous tree.'],
            ['name' => 'Mixed Native Species', 'description' => 'Various native saplings.'],
            ['name' => 'Fruit Trees', 'description' => 'Various fruit-bearing trees.'],
            ['name' => 'Other', 'description' => 'Other species.'],
        ];

        foreach ($treeTypes as $type) {
            TreeType::create($type);
        }

        $org1 = Organization::create([
            'name' => 'Green Valley Residents Association',
            'type' => Organization::TYPE_COMMUNITY_LEADER,
            'description' => 'Community group of Green Valley.',
        ]);

        $org2 = Organization::create([
            'name' => 'EcoRoots Environmental Foundation',
            'type' => Organization::TYPE_ENVIRONMENTAL,
            'description' => 'NGO working for environmental preservation.',
        ]);

        $admin = User::create([
            'name' => 'System Administrator',
            'email' => 'admin@greenerytracker.com',
            'password' => Hash::make('password'),
            'role' => User::ROLE_ADMIN,
            'city' => 'New Delhi',
            'state' => 'Delhi',
            'status' => User::STATUS_APPROVED,
        ]);

        $proposer1 = User::create([
            'name' => 'Green Valley Community',
            'email' => 'leader@greenvalley.org',
            'password' => Hash::make('password'),
            'role' => User::ROLE_PROPOSER,
            'organization_id' => $org1->id,
            'phone' => '9876543210',
            'city' => 'Bengaluru',
            'state' => 'Karnataka',
            'status' => User::STATUS_APPROVED,
        ]);

        $proposer2 = User::create([
            'name' => 'EcoRoots Foundation',
            'email' => 'contact@ecoroots.org',
            'password' => Hash::make('password'),
            'role' => User::ROLE_PROPOSER,
            'organization_id' => $org2->id,
            'phone' => '9123456789',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
            'status' => User::STATUS_APPROVED,
        ]);

        $citizen1 = User::create([
            'name' => 'Priya Sharma',
            'email' => 'priya@example.com',
            'password' => Hash::make('password'),
            'role' => User::ROLE_CITIZEN,
            'phone' => '9988776655',
            'city' => 'Bengaluru',
            'state' => 'Karnataka',
            'status' => User::STATUS_APPROVED,
        ]);

        $citizen2 = User::create([
            'name' => 'Rahul Mehta',
            'email' => 'rahul@example.com',
            'password' => Hash::make('password'),
            'role' => User::ROLE_CITIZEN,
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
            'status' => User::STATUS_APPROVED,
        ]);

        User::create([
            'name' => 'Pending Volunteer',
            'email' => 'pending@example.com',
            'password' => Hash::make('password'),
            'role' => User::ROLE_CITIZEN,
            'city' => 'Pune',
            'state' => 'Maharashtra',
            'status' => User::STATUS_PENDING,
        ]);

        $events = [
            [
                'user_id' => $proposer1->id,
                'title' => 'Neighborhood Park Restoration Drive',
                'description' => 'Join us to plant native species around the central park. Tools and saplings provided. Bring water and gloves.',
                'location_name' => 'Central Community Park',
                'city' => 'Bengaluru',
                'state' => 'Karnataka',
                'tree_type_id' => TreeType::where('name', 'Mixed Native Species')->first()->id,
                'trees_count' => 150,
                'planting_date' => now()->addDays(14)->toDateString(),
                'planting_time' => '08:00',
                'max_participants' => 50,
                'contact_phone' => '9876543210',
                'contact_email' => 'leader@greenvalley.org',
            ],
            [
                'user_id' => $proposer2->id,
                'title' => 'Coastal Mangrove Conservation',
                'description' => 'Environmental organization-led mangrove sapling plantation along the creek. Brief orientation at 7:30 AM.',
                'location_name' => 'Versova Creek Belt',
                'city' => 'Mumbai',
                'state' => 'Maharashtra',
                'tree_type_id' => TreeType::where('name', 'Other')->first()->id,
                'trees_count' => 300,
                'planting_date' => now()->addDays(21)->toDateString(),
                'planting_time' => '07:30',
                'max_participants' => 80,
                'contact_phone' => '9123456789',
                'contact_email' => 'contact@ecoroots.org',
            ],
            [
                'user_id' => $proposer1->id,
                'title' => 'School Campus Green Cover',
                'description' => 'Plant fruit trees with students and parents. Perfect for families and first-time volunteers.',
                'location_name' => 'Govt. Model School Grounds',
                'city' => 'Bengaluru',
                'state' => 'Karnataka',
                'tree_type_id' => TreeType::where('name', 'Fruit Trees')->first()->id,
                'trees_count' => 40,
                'planting_date' => now()->addDays(7)->toDateString(),
                'planting_time' => '09:30',
                'max_participants' => 30,
            ],
            [
                'user_id' => $proposer2->id,
                'title' => 'Urban Heat Island Mitigation',
                'description' => 'Plant Gulmohar and Neem along arterial roads to increase shade canopy in dense neighborhoods.',
                'location_name' => 'Andheri East Boulevard',
                'city' => 'Mumbai',
                'state' => 'Maharashtra',
                'tree_type_id' => TreeType::where('name', 'Gulmohar')->first()->id,
                'trees_count' => 75,
                'planting_date' => now()->addDays(30)->toDateString(),
                'planting_time' => '06:30',
                'max_participants' => 40,
            ],
        ];

        foreach ($events as $data) {
            PlantationEvent::create($data);
        }

        $firstEvent = PlantationEvent::first();
        EventParticipation::create([
            'user_id' => $citizen1->id,
            'plantation_event_id' => $firstEvent->id,
            'status' => EventParticipation::STATUS_CONFIRMED,
        ]);

        EventParticipation::create([
            'user_id' => $citizen2->id,
            'plantation_event_id' => PlantationEvent::find(2)->id,
            'status' => EventParticipation::STATUS_CONFIRMED,
        ]);

        $this->command?->info('Seeded admin (admin@greenerytracker.com / password)');
        $this->command?->info('Seeded proposers, citizens, organizations, tree types, and sample events.');
    }
}
