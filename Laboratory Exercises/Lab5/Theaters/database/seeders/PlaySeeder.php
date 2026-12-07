<?php

namespace Database\Seeders;

use App\Enums\PlayGenreEnum;
use App\Models\Play;
use App\Models\Theater;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class PlaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        $theaters = Theater::all();

        foreach (range(1, 40) as $index) {
            Play::query()
                ->create([
                    'title' => 'The ' . $faker->name() . ' Play',
                    'description' => $faker->realTextBetween(50, 100),
                    'genre' => PlayGenreEnum::cases()[array_rand(PlayGenreEnum::cases())]->value,
                    'theater_id' => $theaters->random()->id,
                    'duration' => $faker->numberBetween(45, 120),
                ]);
        }
    }
}
