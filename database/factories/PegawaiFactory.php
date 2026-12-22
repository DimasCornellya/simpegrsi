<?php

namespace Database\Factories;

use App\Models\Pegawai;
use Illuminate\Database\Eloquent\Factories\Factory;

class PegawaiFactory extends Factory
{
    protected $model = Pegawai::class;

    public function definition(): array
    {
        return ['no_induk' => fake()->unique()->numerify('EMP#####'), 'nama_lengkap' => fake()->name(), 'jk' => fake()->randomElement(['L', 'P'])];
    }
}
