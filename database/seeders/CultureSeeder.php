<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'New Year greetings'],
            [
                'title' => 'New Year greetings',
                'happened_on' => 'The visit week',
                'place' => 'Chinese households',
                'summary' => 'Gong xi fa cai is a wish for the new year, not a demand.',
                'practice' => 'Elders sit. Younger people pour tea where that is the house custom.',
                'source' => 'Everyday custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Gift with both hands'],
            [
                'title' => 'Gift with both hands',
                'happened_on' => 'A visit',
                'place' => 'East Asian hosts differ',
                'summary' => 'Presenting an object with both hands is common courtesy in many Chinese, Korean, and Japanese rooms. The words that go with it are not the same.',
                'practice' => 'Learn the phrase of the house you are entering. Do not use one bow for three countries.',
                'source' => 'Etiquette guides',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Lion dance'],
            [
                'title' => 'Lion dance',
                'happened_on' => 'New Year streets',
                'place' => 'Chinese diaspora',
                'summary' => 'A team sport with a drum. The lion is operated by two people.',
                'practice' => 'Hire a troupe. Do not put a child in a rented head and call it the rite.',
                'source' => 'Performance custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Seasonal food as culture'],
            [
                'title' => 'Seasonal food as culture',
                'happened_on' => 'Not a prescription',
                'place' => 'China',
                'summary' => 'Warming and cooling foods are a household language. They are not a dose.',
                'practice' => 'This desk does not say what to take for an illness.',
                'source' => 'Cultural note, not medical advice',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Family register'],
            [
                'title' => 'Family register',
                'happened_on' => 'The household',
                'place' => 'East Asia',
                'summary' => 'A genealogy here is names the family agrees to write down: person, place, and the festival they kept.',
                'practice' => 'Sample rows are fiction. Do not import a private register you do not hold.',
                'source' => 'Family record',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Chinese wedding tea'],
            [
                'title' => 'Chinese wedding tea',
                'happened_on' => 'The ceremony day',
                'place' => 'Han households',
                'summary' => 'Tea is served to parents in many Han weddings. The order of who sits is the family\'s.',
                'practice' => 'Ask the couple. A hotel package is not the rite.',
                'source' => 'Wedding custom',
            ]
        );
    }
}
