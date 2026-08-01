<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Raised when a lease operation violates a business rule (ownership, unit
 * availability, invalid transition, etc.).
 */
class LeaseException extends RuntimeException
{
    public static function unauthorizedProperty(): self
    {
        return new self('You can only create leases for properties you own.');
    }

    public static function unauthorizedUnit(): self
    {
        return new self('You can only create leases for units in your own properties.');
    }

    public static function unauthorizedTenant(): self
    {
        return new self('You can only create leases for tenants you manage.');
    }

    public static function unitNotVacant(): self
    {
        return new self('The selected unit must be vacant before a lease can be created.');
    }

    public static function unitAlreadyLeased(): self
    {
        return new self('This unit already has an active lease.');
    }

    public static function invalidTermination(): self
    {
        return new self('Only active or pending leases can be terminated.');
    }
}
