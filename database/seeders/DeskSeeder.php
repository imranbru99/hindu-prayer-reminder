<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\SandhyaBell::query()->updateOrCreate(
            ['prayer_name' => 'Prayer 1'],
            [
                'prayer_name' => 'Prayer 1',
                'kept_on' => '2026-12-02',
                'place_name' => 'Place 1',
                'lamp_lit' => true,
                'watch' => 'dawn',
                'minutes' => 3,
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\SandhyaBell::query()->updateOrCreate(
            ['prayer_name' => 'Prayer 2'],
            [
                'prayer_name' => 'Prayer 2',
                'kept_on' => '2026-12-03',
                'place_name' => 'Place 2',
                'lamp_lit' => false,
                'watch' => 'noon',
                'minutes' => 7,
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\SandhyaBell::query()->updateOrCreate(
            ['prayer_name' => 'Prayer 3'],
            [
                'prayer_name' => 'Prayer 3',
                'kept_on' => '2026-12-04',
                'place_name' => 'Place 3',
                'lamp_lit' => true,
                'watch' => 'dusk',
                'minutes' => 11,
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'family',
                'place_name' => 'Sandhyabell Temple',
                'reach' => 'desk1@hindu-prayer-reminder.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'priest',
                'place_name' => 'Sandhyabell Temple',
                'reach' => 'desk2@hindu-prayer-reminder.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'volunteer',
                'place_name' => 'Sandhyabell Temple',
                'reach' => 'desk3@hindu-prayer-reminder.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
    }
}
