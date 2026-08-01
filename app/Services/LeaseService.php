<?php

namespace App\Services;

use App\Enums\LeaseStatus;
use App\Enums\UnitStatus;
use App\Exceptions\LeaseException;
use App\Models\Lease;
use App\Models\Tenant;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class LeaseService
{
    /**
     * Create a lease for the acting landlord (or on behalf of a landlord when
     * the actor is an admin). Ownership is derived from the selected unit and
     * tenant; posted landlord_id, property_id and lease_number are never trusted.
     *
     * @param  array<string, mixed>  $data
     */
    public function createLease(array $data, User $actor): Lease
    {
        return DB::transaction(function () use ($data, $actor): Lease {
            $unit = $this->resolveUnit((int) ($data['unit_id'] ?? 0), $actor);
            $tenant = $this->resolveTenant((int) ($data['tenant_id'] ?? 0), $actor);

            $this->assertUnitIsLeasable($unit);

            $status = $this->resolveStatus($data['lease_status'] ?? null);

            $lease = new Lease($this->sanitize($data));
            $lease->landlord_id = $this->resolveLandlordId($actor, $unit);
            $lease->property_id = $unit->property_id;
            $lease->unit_id = $unit->getKey();
            $lease->tenant_id = $tenant->getKey();
            $lease->previous_lease_id = null;
            $lease->lease_status = $status;
            $lease->save();

            if ($status === LeaseStatus::Active) {
                $this->applyActivationEffects($lease, $actor);
            }

            return $lease->refresh();
        });
    }

    /**
     * Persist edits to an existing lease and reconcile unit occupancy. Runs the
     * activation side-effects when the lease transitions into Active.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateLease(Lease $lease, array $data, User $actor): Lease
    {
        return DB::transaction(function () use ($lease, $data, $actor): Lease {
            $originalStatus = $lease->lease_status;
            $originalUnitId = (int) $lease->unit_id;

            $unit = $this->resolveUnit((int) ($data['unit_id'] ?? $lease->unit_id), $actor);
            $tenant = $this->resolveTenant((int) ($data['tenant_id'] ?? $lease->tenant_id), $actor);
            $status = $this->resolveStatus($data['lease_status'] ?? $lease->lease_status);

            $unitChanged = (int) $unit->getKey() !== $originalUnitId;
            $becomingActive = $originalStatus !== LeaseStatus::Active && $status === LeaseStatus::Active;

            if ($unitChanged || $becomingActive) {
                $this->assertUnitIsLeasable($unit, $lease);
            }

            $lease->fill($this->sanitize($data));
            $lease->landlord_id = $this->resolveLandlordId($actor, $unit, $lease);
            $lease->property_id = $unit->property_id;
            $lease->unit_id = $unit->getKey();
            $lease->tenant_id = $tenant->getKey();
            $lease->lease_status = $status;
            $lease->save();

            $this->reconcileUnits($lease, $originalUnitId, $actor);

            if ($becomingActive) {
                $this->applyActivationEffects($lease, $actor);
            }

            return $lease->refresh();
        });
    }

    /**
     * Create a brand new lease linked to the previous one. The original lease is
     * never modified, preserving the full lease history. Only end date, monthly
     * rent and security deposit are expected to differ.
     *
     * @param  array<string, mixed>  $overrides
     */
    public function renewLease(Lease $lease, array $overrides, User $actor): Lease
    {
        return DB::transaction(function () use ($lease, $overrides, $actor): Lease {
            $start = isset($overrides['start_date'])
                ? Carbon::parse($overrides['start_date'])
                : Carbon::parse($lease->end_date)->addDay();

            $renewal = new Lease([
                'start_date' => $start,
                'end_date' => $overrides['end_date'] ?? Carbon::parse($start)->addYear(),
                'move_in_date' => $overrides['move_in_date'] ?? $start,
                'monthly_rent' => $overrides['monthly_rent'] ?? $lease->monthly_rent,
                'security_deposit' => $overrides['security_deposit'] ?? $lease->security_deposit,
                'payment_due_day' => $lease->payment_due_day,
                'grace_period_days' => $lease->grace_period_days,
                'late_fee_type' => $lease->late_fee_type,
                'late_fee_amount' => $lease->late_fee_amount,
                'renewal_type' => $lease->renewal_type,
                'notes' => $overrides['notes'] ?? $lease->notes,
            ]);

            $renewal->landlord_id = $lease->landlord_id;
            $renewal->property_id = $lease->property_id;
            $renewal->unit_id = $lease->unit_id;
            $renewal->tenant_id = $lease->tenant_id;
            $renewal->previous_lease_id = $lease->getKey();
            $renewal->lease_status = LeaseStatus::Draft;
            $renewal->save();

            activity('leases')
                ->performedOn($renewal)
                ->causedBy($actor)
                ->event('renewed')
                ->withProperties(['previous_lease_id' => $lease->getKey()])
                ->log('Lease renewed from '.$lease->lease_number);

            return $renewal->refresh();
        });
    }

    /**
     * Terminate a lease, free its unit and stop future billing. The historical
     * record is retained.
     */
    public function terminateLease(Lease $lease, Carbon $terminationDate, ?string $reason, User $actor): Lease
    {
        if (! in_array($lease->lease_status, [LeaseStatus::Active, LeaseStatus::Pending], true)) {
            throw LeaseException::invalidTermination();
        }

        return DB::transaction(function () use ($lease, $terminationDate, $reason, $actor): Lease {
            $lease->lease_status = LeaseStatus::Terminated;
            $lease->move_out_date = $terminationDate;

            if (filled($reason)) {
                $stamp = $terminationDate->toDateString();
                $lease->notes = trim(($lease->notes ? $lease->notes."\n" : '')
                    ."[Terminated {$stamp}] ".trim($reason));
            }

            $lease->save();

            $this->releaseUnit($lease, (int) $lease->unit_id);

            activity('leases')
                ->performedOn($lease)
                ->causedBy($actor)
                ->event('terminated')
                ->withProperties([
                    'termination_date' => $terminationDate->toDateString(),
                    'reason' => $reason,
                ])
                ->log('Lease terminated');

            return $lease->refresh();
        });
    }

    /**
     * Duplicate a lease as a new Draft on a vacant unit. Historical leases are
     * never overwritten.
     *
     * @param  array<string, mixed>  $overrides
     */
    public function duplicateLease(Lease $lease, User $actor, array $overrides = []): Lease
    {
        return $this->createLease([
            'unit_id' => $overrides['unit_id'] ?? $lease->unit_id,
            'tenant_id' => $overrides['tenant_id'] ?? $lease->tenant_id,
            'start_date' => $overrides['start_date'] ?? $lease->start_date?->toDateString(),
            'end_date' => $overrides['end_date'] ?? $lease->end_date?->toDateString(),
            'move_in_date' => $overrides['move_in_date'] ?? $lease->move_in_date?->toDateString(),
            'monthly_rent' => $overrides['monthly_rent'] ?? $lease->monthly_rent,
            'security_deposit' => $overrides['security_deposit'] ?? $lease->security_deposit,
            'payment_due_day' => $lease->payment_due_day,
            'grace_period_days' => $lease->grace_period_days,
            'late_fee_type' => $lease->late_fee_type?->value ?? $lease->late_fee_type,
            'late_fee_amount' => $lease->late_fee_amount,
            'renewal_type' => $lease->renewal_type?->value ?? $lease->renewal_type,
            'notes' => $lease->notes,
            'lease_status' => LeaseStatus::Draft->value,
        ], $actor);
    }

    private function applyActivationEffects(Lease $lease, User $actor): void
    {
        $unit = $lease->unit()->first();

        if ($unit && $unit->status !== UnitStatus::Occupied) {
            $unit->status = UnitStatus::Occupied;
            $unit->save();
        }

        if ($lease->signed_at === null) {
            $lease->forceFill(['signed_at' => now()])->saveQuietly();
        }

        $this->generatePaymentSchedule($lease);

        activity('leases')
            ->performedOn($lease)
            ->causedBy($actor)
            ->event('activated')
            ->withProperties([
                'monthly_rent' => $lease->monthly_rent,
                'security_deposit' => $lease->security_deposit,
            ])
            ->log('Lease activated');

        $this->notifyTenant($lease, $actor);
    }

    /**
     * Placeholder for the upcoming Payment module. When active, a lease should
     * generate its recurring rent schedule here. For now the intent is recorded
     * in the activity log so the history is complete.
     */
    private function generatePaymentSchedule(Lease $lease): void
    {
        activity('leases')
            ->performedOn($lease)
            ->event('payment_schedule')
            ->log('Initial payment schedule generated (placeholder)');
    }

    private function notifyTenant(Lease $lease, User $actor): void
    {
        activity('leases')
            ->performedOn($lease)
            ->causedBy($actor)
            ->event('notified')
            ->log('Tenant notified of active lease');
    }

    private function reconcileUnits(Lease $lease, int $originalUnitId, User $actor): void
    {
        if ($originalUnitId !== 0 && $originalUnitId !== (int) $lease->unit_id) {
            $this->releaseUnit($lease, $originalUnitId);
        }

        $unit = $lease->unit()->first();

        if (! $unit) {
            return;
        }

        if ($lease->lease_status === LeaseStatus::Active) {
            if ($unit->status !== UnitStatus::Occupied) {
                $unit->status = UnitStatus::Occupied;
                $unit->save();
            }

            return;
        }

        if ($lease->lease_status?->isClosed()) {
            $this->releaseUnit($lease, (int) $unit->getKey());
        }
    }

    private function releaseUnit(Lease $lease, int $unitId): void
    {
        $unit = Unit::query()->find($unitId);

        if (! $unit) {
            return;
        }

        $hasOtherActiveLease = Lease::query()
            ->where('unit_id', $unitId)
            ->whereKeyNot($lease->getKey())
            ->where('lease_status', LeaseStatus::Active)
            ->exists();

        if (! $hasOtherActiveLease && $unit->status === UnitStatus::Occupied) {
            $unit->status = UnitStatus::Vacant;
            $unit->save();
        }
    }

    private function resolveUnit(int $unitId, User $actor): Unit
    {
        $unit = Unit::query()->with('property:id,landlord_id')->find($unitId);

        if (! $unit) {
            throw LeaseException::unauthorizedUnit();
        }

        if (! $actor->isAdmin() && ! $unit->isOwnedBy($actor)) {
            throw LeaseException::unauthorizedUnit();
        }

        return $unit;
    }

    private function resolveTenant(int $tenantId, User $actor): Tenant
    {
        $tenant = Tenant::query()->find($tenantId);

        if (! $tenant) {
            throw LeaseException::unauthorizedTenant();
        }

        if (! $actor->isAdmin() && ! $tenant->isOwnedBy($actor)) {
            throw LeaseException::unauthorizedTenant();
        }

        return $tenant;
    }

    private function resolveLandlordId(User $actor, Unit $unit, ?Lease $existing = null): int
    {
        if ($actor->isAdmin()) {
            return (int) ($unit->property?->landlord_id
                ?? $unit->property()->value('landlord_id')
                ?? $existing?->landlord_id
                ?? $actor->getKey());
        }

        return (int) $actor->getKey();
    }

    private function assertUnitIsLeasable(Unit $unit, ?Lease $excluding = null): void
    {
        $hasActiveLease = Lease::query()
            ->where('unit_id', $unit->getKey())
            ->when(
                $excluding,
                fn ($query) => $query->whereKeyNot($excluding->getKey()),
            )
            ->where('lease_status', LeaseStatus::Active)
            ->exists();

        if ($hasActiveLease) {
            throw LeaseException::unitAlreadyLeased();
        }

        $occupiedBySelf = $excluding
            && (int) $excluding->unit_id === (int) $unit->getKey()
            && $excluding->lease_status === LeaseStatus::Active;

        if (! $occupiedBySelf && $unit->status !== UnitStatus::Vacant) {
            throw LeaseException::unitNotVacant();
        }
    }

    private function resolveStatus(mixed $status): LeaseStatus
    {
        if ($status instanceof LeaseStatus) {
            return $status;
        }

        return LeaseStatus::tryFrom((string) $status) ?? LeaseStatus::Draft;
    }

    /**
     * Strip fields that must never be mass-assigned from user input.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function sanitize(array $data): array
    {
        unset(
            $data['id'],
            $data['landlord_id'],
            $data['property_id'],
            $data['lease_number'],
            $data['previous_lease_id'],
        );

        return $data;
    }
}
