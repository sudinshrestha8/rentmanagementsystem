<?php

namespace Database\Factories;

use App\Enums\LateFeeType;
use App\Enums\LeaseStatus;
use App\Enums\RenewalType;
use App\Enums\UnitStatus;
use App\Models\Lease;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<Lease>
 */
class LeaseFactory extends Factory
{
    protected $model = Lease::class;

    public function definition(): array
    {
        $start = Carbon::parse($this->faker->dateTimeBetween('-6 months', 'now'));
        $end = (clone $start)->addYear();
        $rent = $this->faker->randomFloat(2, 8000, 50000);

        return [
            'lease_number' => null,
            'landlord_id' => User::factory()->landlord(),
            'property_id' => Property::factory(),
            'unit_id' => Unit::factory()->withStatus(UnitStatus::Vacant),
            'tenant_id' => Tenant::factory(),
            'previous_lease_id' => null,
            'start_date' => $start->toDateString(),
            'end_date' => $end->toDateString(),
            'move_in_date' => $start->toDateString(),
            'move_out_date' => null,
            'monthly_rent' => $rent,
            'security_deposit' => round($rent * 2, 2),
            'payment_due_day' => $this->faker->numberBetween(1, 28),
            'grace_period_days' => $this->faker->numberBetween(0, 10),
            'late_fee_type' => LateFeeType::Fixed,
            'late_fee_amount' => $this->faker->randomFloat(2, 200, 2000),
            'lease_status' => LeaseStatus::Draft,
            'renewal_type' => RenewalType::Manual,
            'contract_file' => null,
            'notes' => $this->faker->optional()->sentence(),
            'signed_at' => null,
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (Lease $lease): void {
            if ($lease->unit_id && (! $lease->property_id || ! $lease->landlord_id)) {
                $unit = Unit::query()->with('property:id,landlord_id')->find($lease->unit_id);

                if ($unit) {
                    $lease->property_id ??= $unit->property_id;
                    $lease->landlord_id ??= $unit->property?->landlord_id;
                }
            }
        });
    }

    public function forUnit(Unit $unit): static
    {
        $unit->loadMissing('property:id,landlord_id');

        return $this->state(fn (): array => [
            'unit_id' => $unit->getKey(),
            'property_id' => $unit->property_id,
            'landlord_id' => $unit->property?->landlord_id,
        ]);
    }

    public function forTenant(Tenant $tenant): static
    {
        return $this->state(fn (): array => [
            'tenant_id' => $tenant->getKey(),
            'landlord_id' => $tenant->landlord_id,
        ]);
    }

    public function forLandlord(User $landlord): static
    {
        $property = Property::factory()->forLandlord($landlord)->create();
        $unit = Unit::factory()->forProperty($property)->withStatus(UnitStatus::Vacant)->create();
        $tenant = Tenant::factory()->forLandlord($landlord)->create();

        return $this->state(fn (): array => [
            'landlord_id' => $landlord->getKey(),
            'property_id' => $property->getKey(),
            'unit_id' => $unit->getKey(),
            'tenant_id' => $tenant->getKey(),
        ]);
    }

    public function withStatus(LeaseStatus $status): static
    {
        return $this->state(fn (): array => ['lease_status' => $status]);
    }

    public function active(): static
    {
        return $this->state(fn (): array => [
            'lease_status' => LeaseStatus::Active,
            'signed_at' => now(),
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (): array => ['lease_status' => LeaseStatus::Draft]);
    }

    public function terminated(): static
    {
        return $this->state(fn (): array => [
            'lease_status' => LeaseStatus::Terminated,
            'move_out_date' => now()->toDateString(),
        ]);
    }
}
