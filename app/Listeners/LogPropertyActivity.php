<?php

namespace App\Listeners;

use App\Events\PropertyCreated;
use App\Events\PropertyDeleted;
use App\Events\PropertyUpdated;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Request;
use Throwable;

class LogPropertyActivity
{
    public function handleCreated(PropertyCreated $event): void
    {
        $this->writeAudit(
            userId: $event->actor->id,
            action: 'property.created',
            recordId: $event->property->id,
            oldValues: null,
            newValues: $this->propertyPayload($event->property->toArray()),
        );
    }

    public function handleUpdated(PropertyUpdated $event): void
    {
        $this->writeAudit(
            userId: $event->actor->id,
            action: 'property.updated',
            recordId: $event->property->id,
            oldValues: $this->propertyPayload($event->oldValues),
            newValues: $this->propertyPayload($event->property->toArray()),
        );
    }

    public function handleDeleted(PropertyDeleted $event): void
    {
        $this->writeAudit(
            userId: $event->actor->id,
            action: 'property.deleted',
            recordId: $event->property->id,
            oldValues: $this->propertyPayload($event->snapshot),
            newValues: null,
        );
    }

    /**
     * @param  array<string, mixed>|null  $oldValues
     * @param  array<string, mixed>|null  $newValues
     */
    private function writeAudit(
        int $userId,
        string $action,
        int $recordId,
        ?array $oldValues,
        ?array $newValues,
    ): void {
        try {
            AuditLog::query()->create([
                'user_id' => $userId,
                'action' => $action,
                'table_name' => 'properties',
                'record_id' => $recordId,
                'old_values' => $oldValues,
                'new_values' => $newValues,
                'ip_address' => Request::ip(),
                'user_agent' => Request::userAgent(),
                'created_at' => now(),
            ]);
        } catch (Throwable $e) {
            // Audit failures must never break the primary request.
            Log::error('Failed to write property audit log', [
                'action' => $action,
                'record_id' => $recordId,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function propertyPayload(array $data): array
    {
        return collect($data)
            ->only([
                'property_name', 'property_type', 'description', 'address', 'city',
                'state', 'country', 'postal_code', 'latitude', 'longitude',
                'total_units', 'status', 'landlord_id',
            ])
            ->map(function ($value) {
                if (is_object($value) && enum_exists($value::class) && property_exists($value, 'value')) {
                    return $value->value;
                }

                return $value;
            })
            ->all();
    }
}
