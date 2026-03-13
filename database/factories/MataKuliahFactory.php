<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MataKuliah>
 */
class MataKuliahFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kode_mk' => $this->faker->unique()->bothify('MK###'),
            'nama_mk' => $this->faker->words(3, true),
            'sks' => $this->faker->randomElement([2, 3, 4]),
            'dosen_pengampu' => $this->faker->name(),
        ];
    }
}
