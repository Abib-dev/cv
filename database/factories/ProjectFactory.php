<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Project> */
class ProjectFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->unique()->sentence(3),
            'description' => fake('fr_FR')->paragraph(),
            'role' => 'Développeur backend',
            'technologies' => 'PHP, Laravel',
            'bullets' => ['Création d’une application accessible.', 'Livraison avec tests automatisés.'],
            'repository_url' => 'https://github.example.test/project',
            'demo_url' => 'https://projects.example.test/project',
            'link_label' => 'Voir le projet',
            'image_path' => null,
            'image_url' => '',
            'start_date' => '2025-01-01',
            'end_date' => null,
            'is_featured' => false,
            'sort_order' => 0,
        ];
    }
}
