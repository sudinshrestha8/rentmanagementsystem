<?php

namespace App\Repositories;

use App\Enums\PropertyStatus;
use App\Enums\PropertyType;
use App\Models\Property;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class PropertyRepository
{
    /**
     * Paginated, filtered listing for a landlord (or all for admin).
     *
     * @param  array{
     *     search?: string|null,
     *     status?: string|null,
     *     type?: string|null,
     *     sort?: string|null,
     *     per_page?: int|null,
     *     trashed?: bool|null
     * }  $filters
     */
    public function paginateForUser(User $user, array $filters = []): LengthAwarePaginator
    {
        $query = Property::query()->with(['landlord:id,name,first_name,last_name,email']);

        if ($user->isAdmin()) {
            // Admins can see all properties.
        } else {
            $query->ownedBy($user);
        }

        if (! empty($filters['trashed'])) {
            $query->onlyTrashed();
        }

        if (! empty($filters['search'])) {
            $query->search($filters['search']);
        }

        if (! empty($filters['status']) && in_array($filters['status'], PropertyStatus::values(), true)) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['type']) && in_array($filters['type'], PropertyType::values(), true)) {
            $query->ofType($filters['type']);
        }

        $this->applySort($query, $filters['sort'] ?? 'newest');

        $perPage = (int) ($filters['per_page'] ?? 12);
        $perPage = max(6, min($perPage, 48));

        return $query->paginate($perPage)->withQueryString();
    }

    public function findOwnedOrFail(int $id, User $user): Property
    {
        $query = Property::query()->with(['landlord:id,name,first_name,last_name,email', 'units']);

        if (! $user->isAdmin()) {
            $query->ownedBy($user);
        }

        return $query->findOrFail($id);
    }

    public function findTrashedOwnedOrFail(int $id, User $user): Property
    {
        $query = Property::onlyTrashed();

        if (! $user->isAdmin()) {
            $query->ownedBy($user);
        }

        return $query->findOrFail($id);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Property
    {
        return Property::query()->create($data);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Property $property, array $data): Property
    {
        $property->fill($data);
        $property->save();

        return $property->refresh();
    }

    public function softDelete(Property $property): bool
    {
        return (bool) $property->delete();
    }

    public function restore(Property $property): bool
    {
        return (bool) $property->restore();
    }

    /**
     * @return array{total: int, active: int, inactive: int}
     */
    public function summaryForUser(User $user): array
    {
        $base = Property::query();

        if (! $user->isAdmin()) {
            $base->ownedBy($user);
        }

        $row = $base
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as active", [PropertyStatus::Active->value])
            ->selectRaw("SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as inactive", [PropertyStatus::Inactive->value])
            ->first();

        return [
            'total' => (int) ($row->total ?? 0),
            'active' => (int) ($row->active ?? 0),
            'inactive' => (int) ($row->inactive ?? 0),
        ];
    }

    private function applySort(Builder $query, string $sort): void
    {
        match ($sort) {
            'oldest' => $query->orderBy('created_at', 'asc')->orderBy('id', 'asc'),
            'alphabetical' => $query->orderBy('property_name', 'asc')->orderBy('id', 'asc'),
            'alphabetical_desc' => $query->orderBy('property_name', 'desc')->orderBy('id', 'desc'),
            default => $query->orderBy('created_at', 'desc')->orderBy('id', 'desc'),
        };
    }
}
