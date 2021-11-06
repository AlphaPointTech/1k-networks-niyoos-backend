<?php

use Illuminate\Database\Seeder;

class LanguageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $languages = [
            ['en', 'English'],
            ['hi', 'Hindi']
        ];

        foreach ($languages as $language) {
            \App\Models\Language::create([
                'iso2' => $language[0],
                'name' => $language[1],
            ]);
        }
    }
}
