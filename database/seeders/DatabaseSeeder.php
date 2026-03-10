<?php

namespace Database\Seeders;

use App\Models\Emergency;
use App\Models\Responder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seed Responders
        $responders = [
            ['name' => 'John Martinez',   'badge_number' => 'P-1001', 'unit' => 'Police',  'status' => 'available', 'phone' => '555-1001', 'location' => 'Station A'],
            ['name' => 'Sarah Johnson',   'badge_number' => 'F-2001', 'unit' => 'Fire',    'status' => 'on_duty',   'phone' => '555-2001', 'location' => 'Oak Street'],
            ['name' => 'Mike Chen',       'badge_number' => 'M-3001', 'unit' => 'Medical', 'status' => 'available', 'phone' => '555-3001', 'location' => 'Hospital HQ'],
            ['name' => 'Emily Rodriguez', 'badge_number' => 'P-1002', 'unit' => 'Police',  'status' => 'available', 'phone' => '555-1002', 'location' => 'Station B'],
            ['name' => 'David Kim',       'badge_number' => 'F-2002', 'unit' => 'Fire',    'status' => 'on_duty',   'phone' => '555-2002', 'location' => 'Industrial Park'],
            ['name' => 'Lisa Thompson',   'badge_number' => 'R-4001', 'unit' => 'Rescue',  'status' => 'available', 'phone' => '555-4001', 'location' => 'Rescue HQ'],
            ['name' => 'Carlos Rivera',   'badge_number' => 'M-3002', 'unit' => 'Medical', 'status' => 'available', 'phone' => '555-3002', 'location' => 'Mobile Unit 1'],
            ['name' => 'Anna White',      'badge_number' => 'P-1003', 'unit' => 'Police',  'status' => 'on_duty',   'phone' => '555-1003', 'location' => 'Bank District'],
            ['name' => 'James Brown',     'badge_number' => 'F-2003', 'unit' => 'Fire',    'status' => 'available', 'phone' => '555-2003', 'location' => 'Station C'],
            ['name' => 'Olivia Davis',    'badge_number' => 'M-3003', 'unit' => 'Medical', 'status' => 'available', 'phone' => '555-3003', 'location' => 'Hospital HQ'],
            ['name' => 'Ryan Wilson',     'badge_number' => 'R-4002', 'unit' => 'Rescue',  'status' => 'available', 'phone' => '555-4002', 'location' => 'Rescue HQ'],
            ['name' => 'Sophia Lee',      'badge_number' => 'P-1004', 'unit' => 'Police',  'status' => 'off_duty',  'phone' => '555-1004', 'location' => 'Station A'],
        ];

        foreach ($responders as $responder) {
            Responder::create($responder);
        }

        // Seed Emergencies
        $emergencies = [
            [
                'title'       => 'Building Fire at Oak Street',
                'type'        => 'fire',
                'location'    => 'Oak Street, Downtown',
                'severity'    => 'critical',
                'status'      => 'active',
                'description' => 'Large fire engulfing 3-story commercial building. Multiple units responding.',
                'responders_assigned' => 4,
                'reported_at' => now()->subHours(1),
            ],
            [
                'title'       => 'Gas Leak at Industrial Park',
                'type'        => 'gas_leak',
                'location'    => 'Industrial Park, Zone 4',
                'severity'    => 'critical',
                'status'      => 'active',
                'description' => 'Major gas pipeline rupture. Area evacuated. Hazmat team on site.',
                'responders_assigned' => 3,
                'reported_at' => now()->subMinutes(45),
            ],
            [
                'title'       => 'Hostage Situation at Bank',
                'type'        => 'hostage',
                'location'    => 'First National Bank, Main St',
                'severity'    => 'critical',
                'status'      => 'active',
                'description' => 'Armed suspects holding civilians. Negotiators deployed.',
                'responders_assigned' => 5,
                'reported_at' => now()->subMinutes(30),
            ],
            [
                'title'       => 'Multi-Vehicle Accident',
                'type'        => 'accident',
                'location'    => 'Highway 90, Mile 15',
                'severity'    => 'high',
                'status'      => 'active',
                'description' => 'Three-vehicle collision with injuries. Road blocked.',
                'responders_assigned' => 2,
                'reported_at' => now()->subHours(2),
            ],
            [
                'title'       => 'Flash Flood Warning',
                'type'        => 'flood',
                'location'    => 'River District, Low Areas',
                'severity'    => 'high',
                'status'      => 'active',
                'description' => 'Rising water levels. Evacuation orders issued for riverside homes.',
                'responders_assigned' => 3,
                'reported_at' => now()->subHours(3),
            ],
            [
                'title'       => 'Armed Robbery in Progress',
                'type'        => 'crime',
                'location'    => 'Central Mall, Floor 2',
                'severity'    => 'high',
                'status'      => 'active',
                'description' => 'Armed suspects reported inside mall. Security and police responding.',
                'responders_assigned' => 2,
                'reported_at' => now()->subMinutes(15),
            ],
            [
                'title'       => 'Residential Fire - Elm Ave',
                'type'        => 'fire',
                'location'    => '45 Elm Avenue',
                'severity'    => 'medium',
                'status'      => 'resolved',
                'description' => 'Kitchen fire contained. No injuries.',
                'responders_assigned' => 2,
                'reported_at' => now()->subDays(1),
                'resolved_at' => now()->subDays(1)->addHours(1),
            ],
            [
                'title'       => 'Medical Emergency - Heart Attack',
                'type'        => 'medical',
                'location'    => 'City Park, Bench Area',
                'severity'    => 'high',
                'status'      => 'resolved',
                'description' => 'Patient stabilized and transported to hospital.',
                'responders_assigned' => 2,
                'reported_at' => now()->subDays(2),
                'resolved_at' => now()->subDays(2)->addMinutes(25),
            ],
            [
                'title'       => 'Earthquake Tremor',
                'type'        => 'earthquake',
                'location'    => 'City-wide',
                'severity'    => 'medium',
                'status'      => 'resolved',
                'description' => 'Minor tremor 3.2 magnitude. Structural inspections underway.',
                'responders_assigned' => 4,
                'reported_at' => now()->subDays(3),
                'resolved_at' => now()->subDays(2),
            ],
            // More resolved emergencies to fill history
            ['title' => 'Power Line Down', 'type' => 'accident', 'location' => 'Maple St', 'severity' => 'medium', 'status' => 'resolved', 'description' => 'Downed line secured.', 'responders_assigned' => 1, 'reported_at' => now()->subDays(4), 'resolved_at' => now()->subDays(4)->addHours(2)],
            ['title' => 'Chemical Spill', 'type' => 'gas_leak', 'location' => 'Warehouse District', 'severity' => 'low', 'status' => 'resolved', 'description' => 'Minor spill cleaned up.', 'responders_assigned' => 2, 'reported_at' => now()->subDays(5), 'resolved_at' => now()->subDays(5)->addHours(1)],
            ['title' => 'Missing Person', 'type' => 'crime', 'location' => 'North Park', 'severity' => 'low', 'status' => 'resolved', 'description' => 'Found safe.', 'responders_assigned' => 2, 'reported_at' => now()->subDays(6), 'resolved_at' => now()->subDays(5)],
            ['title' => 'Flood - Basement Rescue', 'type' => 'flood', 'location' => 'Riverside Ave', 'severity' => 'high', 'status' => 'resolved', 'description' => '3 residents rescued from flooding.', 'responders_assigned' => 3, 'reported_at' => now()->subDays(7), 'resolved_at' => now()->subDays(7)->addHours(3)],
            ['title' => 'Vehicle Fire', 'type' => 'fire', 'location' => 'Hwy 12', 'severity' => 'medium', 'status' => 'resolved', 'description' => 'Car fire extinguished.', 'responders_assigned' => 2, 'reported_at' => now()->subDays(8), 'resolved_at' => now()->subDays(8)->addMinutes(40)],
            ['title' => 'Assault Report', 'type' => 'crime', 'location' => 'West Side', 'severity' => 'medium', 'status' => 'resolved', 'description' => 'Suspects apprehended.', 'responders_assigned' => 2, 'reported_at' => now()->subDays(9), 'resolved_at' => now()->subDays(9)->addHours(1)],
        ];

        foreach ($emergencies as $emergency) {
            Emergency::create($emergency);
        }
    }
}