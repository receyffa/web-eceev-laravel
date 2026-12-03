<?php

namespace Database\Factories;

use App\Models\Portofolio;
use Illuminate\Database\Eloquent\Factories\Factory;

class PortofolioFactory extends Factory
{
    protected $model = Portofolio::class;

    public function definition(): array
    {
        return [
            'nama_proyek' => fake()->sentence(3),
            'deskripsi' => fake()->paragraph(),
            'gambar' => 'assets/my porto.jpeg',
            'link_proyek' => '#',
        ];
    }
}