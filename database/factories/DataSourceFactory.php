<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\DataSource;

class DataSourceFactory extends Factory
{
    protected $model = DataSource::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->randomElement(['NewsApiOrg', 'NewsApiAi', 'Guardian', 'BbcNews']),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}