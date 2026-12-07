<?php

namespace Database\Seeders;

use App\Enums\PathDifficultyEnum;
use App\Models\Mountain;
use App\Models\Path;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;


class PathSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        $mountains = Mountain::all();

        foreach (range(1, 30) as $index) {
            Path::query()
                ->create([
                    'name' => fake()->words(2, true),
                    'description' => fake()->sentence(20),
                    'difficulty' => PathDifficultyEnum::cases()[array_rand(PathDifficultyEnum::cases())]->value,
                    'mountain_id' => $mountains->random()->id,
                    'equipment' => fake()->words(5, true),
                ]);
        }
    }
}
