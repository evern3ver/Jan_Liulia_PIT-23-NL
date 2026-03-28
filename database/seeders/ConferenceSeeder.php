<?php

namespace Database\Seeders;

use App\Models\Conference;
use Illuminate\Database\Seeder;

class ConferenceSeeder extends Seeder
{
    public function run(): void
    {
        // some test conferences
        Conference::create([
            'title' => 'Konferencija Nr. 1',
            'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.',
            'lecturers' => 'Lektorius Lektoriauskas, Dėstytojas Dėstytojauskas',
            'date' => '2026-02-15',
            'time' => '09:00',
            'address' => 'Gatvė g. 1, Miestas',
            'max_participants' => 100,
        ]);

        Conference::create([
            'title' => 'Konferencija Nr. 2',
            'description' => 'Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.',
            'lecturers' => 'Profesorius Profesoriauskas',
            'date' => '2026-03-20',
            'time' => '10:00',
            'address' => 'Gatvė g. 2, Miestas',
            'max_participants' => 75,
        ]);

        Conference::create([
            'title' => 'Konferencija Nr. 3',
            'description' => 'Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.',
            'lecturers' => 'Docentas Docentauskas, Asistentas Asistentauskas',
            'date' => '2024-01-10',
            'time' => '14:00',
            'address' => 'Gatvė g. 3, Miestas',
            'max_participants' => 200,
        ]);

        Conference::create([
            'title' => 'Konferencija Nr. 4',
            'description' => 'Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.',
            'lecturers' => 'Mokslininkas Mokslinauskauskas',
            'date' => '2026-02-15',
            'time' => '14:00',
            'address' => 'Gatvė g. 4, Miestas',
            'max_participants' => 150,
        ]);

        Conference::create([
            'title' => 'Konferencija Nr. 5',
            'description' => 'Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium.',
            'lecturers' => 'Tyrinėtojas Tyrinėtojauskas',
            'date' => '2024-01-18',
            'time' => '09:00',
            'address' => 'Gatvė g. 5, Miestas',
            'max_participants' => 50,
        ]);

        Conference::create([
            'title' => 'Konferencija Nr. 6',
            'description' => 'Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit.',
            'lecturers' => 'Ekspertas Ekspertauskas, Specialistas Specialistauskas',
            'date' => '2026-02-15',
            'time' => '09:00',
            'address' => 'Gatvė g. 6, Miestas',
            'max_participants' => 60,
        ]);
    }
}
