<?php

namespace App\Events;

use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PropertyUpdated
{
    use Dispatchable, SerializesModels;

    /**
     * @param  array<string, mixed>  $oldValues
     */
    public function __construct(
        public readonly Property $property,
        public readonly User $actor,
        public readonly array $oldValues = [],
    ) {}
}
