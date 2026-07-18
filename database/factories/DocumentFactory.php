<?php

namespace Database\Factories;

use App\Models\Document;
use App\Models\Lease;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class DocumentFactory extends Factory
{
    protected $model = Document::class;

    public function definition(): array
    {
        $lease = Lease::query()->inRandomOrder()->first();

        return [
            'lease_id' => $lease?->id ?? Lease::factory()->create()->id,
            'document_name' => $this->faker->word().'.pdf',
            'document_type' => $this->faker->randomElement(['LEASE', 'RECEIPT', 'ID', 'OTHER']),
            'file_path' => 'documents/'.$this->faker->uuid().'.pdf',
            'uploaded_by' => User::query()->where('role', 'ADMIN')->inRandomOrder()->value('id') ?? User::factory()->create(['role' => 'ADMIN'])->id,
        ];
    }
}
