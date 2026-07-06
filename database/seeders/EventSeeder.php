<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            [
                'title'    => 'K-Pop Gathering Bandung 2025',
                'category' => 'Kpop Event',
                'image'    => null,
                'features' => ['Studio Rental', 'Sound System', 'Community Event'],
                'is_active'=> true,
            ],
            [
                'title'    => 'Nobar Final Liga Champions',
                'category' => 'Nobar',
                'image'    => null,
                'features' => ['Big Screen', 'Food Package', 'Fan Gathering'],
                'is_active'=> true,
            ],
            [
                'title'    => 'Birthday Party Private Studio',
                'category' => 'Birthday',
                'image'    => null,
                'features' => ['Decoration', 'Private Room', 'Catering'],
                'is_active'=> true,
            ],
            [
                'title'    => 'Company Gathering & Screening',
                'category' => 'Corporate',
                'image'    => null,
                'features' => ['Private Hall', 'Projector', 'Catering', 'MC'],
                'is_active'=> true,
            ],
        ];

        foreach ($events as $event) {
            Event::create($event);
        }
    }
}