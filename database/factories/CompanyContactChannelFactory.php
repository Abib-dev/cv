<?php

namespace Database\Factories;

use App\Models\CompanyContact;
use App\Models\CompanyContactChannel;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<CompanyContactChannel> */
class CompanyContactChannelFactory extends Factory
{
    public function definition(): array
    {
        $type = fake()->randomElement(['email', 'phone', 'website']);

        return [
            'company_contact_id' => CompanyContact::factory(),
            'type' => $type,
            'label' => match ($type) {
                'email' => 'Email',
                'phone' => 'Téléphone',
                default => 'Site web',
            },
            'value' => $type === 'email' ? fake()->safeEmail() : ($type === 'phone' ? '+33 6 12 34 56 78' : 'https://example.test'),
            'sort_order' => 0,
        ];
    }
}
