<?php

namespace App\Events;

use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PropertyDeleted
{
    use Dispatchable, SerializesModels;

    /**
     * @param  array<string, mixed>  $snapshot
     */
    public function __construct(
        public readonly Property $property,
        public readonly User $actor,
        public readonly array $snapshot = [],
    ) {}
}
