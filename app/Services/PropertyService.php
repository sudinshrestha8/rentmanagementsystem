<?php

namespace App\Services;

use App\Events\PropertyCreated;
use App\Events\PropertyDeleted;
use App\Events\PropertyUpdated;
use App\Models\Property;
use App\Models\User;
use App\Repositories\PropertyRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class PropertyService
{
    public function __construct(
        private readonly PropertyRepository $properties,
    ) {}

    /**
     * @param  array{
     *     search?: string|null,
     *     status?: string|null,
     *     type?: string|null,
     *     sort?: string|null,
     *     per_page?: int|null,
     *     trashed?: bool|null
     * }  $filters
     */
    public function list(User $user, array $filters = []): LengthAwarePaginator
    {
        return $this->properties->paginateForUser($user, $filters);
    }

    public function summary(User $user): array
    {
        return $this->properties->summaryForUser($user);
    }

    public function findForUser(int $id, User $user): Property
    {
        return $this->properties->findOwnedOrFail($id, $user);
    }

    /**
     * @param  array<string, mixed>  $validated
     *
     * @throws Throwable
     */
    public function create(User $landlord, array $validated): Property
    {
        return DB::transaction(function () use ($landlord, $validated) {
            $payload = $this->preparePayload($validated);
            $payload['landlord_id'] = $landlord->id;

            // Never allow clients to set landlord_id themselves.
            unset($validated['landlord_id']);

            $property = $this->properties->create($payload);

            event(new PropertyCreated($property, $landlord));

            Log::info('Property created', [
                'property_id' => $property->id,
                'landlord_id' => $landlord->id,
                'property_name' => $property->property_name,
            ]);

            return $property;
        });
    }

    /**
     * @param  array<string, mixed>  $validated
     *
     * @throws Throwable
     */
    public function update(Property $property, User $actor, array $validated): Property
    {
        return DB::transaction(function () use ($property, $actor, $validated) {
            $before = $property->only([
                'property_name', 'property_type', 'description', 'address', 'city',
                'state', 'country', 'postal_code', 'latitude', 'longitude',
                'total_units', 'status',
            ]);

            $payload = $this->preparePayload($validated);

            // Ownership is immutable via this module.
            unset($payload['landlord_id']);

            $updated = $this->properties->update($property, $payload);

            event(new PropertyUpdated($updated, $actor, $before));

            Log::info('Property updated', [
                'property_id' => $updated->id,
                'actor_id' => $actor->id,
            ]);

            return $updated;
        });
    }

    /**
     * @throws Throwable
     */
    public function delete(Property $property, User $actor): void
    {
        DB::transaction(function () use ($property, $actor) {
            $snapshot = $property->only([
                'property_name', 'property_type', 'description', 'address', 'city',
                'state', 'country', 'postal_code', 'latitude', 'longitude',
                'total_units', 'status', 'landlord_id',
            ]);

            $this->properties->softDelete($property);

            event(new PropertyDeleted($property, $actor, $snapshot));

            Log::info('Property soft-deleted', [
                'property_id' => $property->id,
                'actor_id' => $actor->id,
            ]);
        });
    }

    /**
     * @throws Throwable
     */
    public function restore(int $id, User $actor): Property
    {
        return DB::transaction(function () use ($id, $actor) {
            $property = $this->properties->findTrashedOwnedOrFail($id, $actor);

            $this->properties->restore($property);

            Log::info('Property restored', [
                'property_id' => $property->id,
                'actor_id' => $actor->id,
            ]);

            return $property->fresh();
        });
    }

    /**
     * Sanitize + normalize validated input before persistence.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function preparePayload(array $data): array
    {
        $stringFields = [
            'property_name', 'description', 'address', 'city',
            'state', 'country', 'postal_code',
        ];

        foreach ($stringFields as $field) {
            if (! array_key_exists($field, $data)) {
                continue;
            }

            if ($data[$field] === null) {
                continue;
            }

            $value = trim(strip_tags((string) $data[$field]));
            $data[$field] = $value === '' ? null : $value;
        }

        if (blank($data['country'] ?? null)) {
            $data['country'] = 'Nepal';
        }

        if (array_key_exists('latitude', $data) && $data['latitude'] === '') {
            $data['latitude'] = null;
        }

        if (array_key_exists('longitude', $data) && $data['longitude'] === '') {
            $data['longitude'] = null;
        }

        if (array_key_exists('total_units', $data) && $data['total_units'] === '') {
            $data['total_units'] = 0;
        }

        // Never allow landlord_id through mass assignment path from clients.
        unset($data['landlord_id'], $data['id'], $data['_token'], $data['_method']);

        return $data;
    }
}
