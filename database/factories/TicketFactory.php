<?php

namespace Database\Factories;
use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ticket>
 */
class TicketFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $statuses = ['new', 'in_progress', 'processed'];
        
        return [
            'customer_id' => Customer::factory(),
            'subject' => fake()->sentence(3),
            'content' => fake()->paragraph(3),
            'status' => fake()->randomElement($statuses),
            'response_date' => fake()->optional()->dateTimeThisMonth(),
        ];
    }
}
