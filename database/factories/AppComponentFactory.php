<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\AppComponent\AppComponent;
use Faker\Generator as Faker;
use App\Models\AppComponent\AppComponentUnit;
use App\Models\AppImage;
use App\Models\AppComponent\AppObject;
use App\Models\Product;

$factory->define(AppComponent::class, function (Faker $faker) {
    return [
        'name' => $faker->word,
        'slug' => $faker->slug,
        'type' => $faker->word,
        'rows' => $faker->randomNumber(1),
        'columns' => $faker->randomNumber(1),
        'active' => $faker->boolean,
        'order' => 1,
    ];
});

$factory->define(AppComponentUnit::class, function (Faker $faker) {
    $object = $faker->randomElement([AppObject::class]); // , Product::class
    return [
        'component_id' => factory(AppComponent::class)->create()->id,
        'unitable_type' => $object,
        'unitable_id' => factory($object)->create()->id,
        'type' => $faker->word,
        'order' => 1,
        'active' => $faker->boolean,
    ];
});

$factory->define(AppObject::class, function (Faker $faker) {
    return [
        'name' => $faker->word,
        'type' => $faker->word,
        'active' => $faker->boolean,
    ];
});

$factory->define(AppImage::class, function (Faker $faker) {
    $imageable = $faker->randomElement([AppComponent::class, AppComponentUnit::class, AppObject::class]);
    return [
        'imageable_type' => $imageable,
        'imageable_id' => factory($imageable)->create()->id,
        'path' => $faker->imageUrl(),
        'name' => $faker->word,
        'type' => $faker->word,
    ];
});
