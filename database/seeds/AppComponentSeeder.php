<?php

use Illuminate\Database\Seeder;
use App\Models\AppComponent\AppComponent;
use App\Models\AppComponent\AppComponentUnit;
use App\Models\AppComponent\AppObject;
use App\Models\AppImage;

class AppComponentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        factory(AppObject::class, 100)->create();

        factory(AppComponent::class, 100)->create()->each(function ($component) {
            $component->units()->save(factory(AppComponentUnit::class)->make());
        });

        factory(AppImage::class, 100)->create();
    }
}
