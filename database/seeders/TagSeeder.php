<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Tags are a controlled list (you choose from these), so we
        // create them by hand instead of generating random words.
        $tags = [
            'Laravel',
            'PHP',
            'JavaScript',
            'Career',
            'Remote Work',
            'Tutorial',
            'Interview Tips',
            'Frontend',
        ];

        foreach ($tags as $title) {
            Tag::create(['title' => $title]);
        }
    }
}
