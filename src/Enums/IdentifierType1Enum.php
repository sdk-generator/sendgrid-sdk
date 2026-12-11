<?php

declare(strict_types=1);

namespace SendGridSDK\Enums;

/**
 * Used by:
 * - IdentifierType1
 */
enum IdentifierType1Enum: string
{
    case AnonymousId = 'anonymous_id';
    case Email = 'email';
    case ExternalId = 'external_id';
    case PhoneNumberId = 'phone_number_id';
}
