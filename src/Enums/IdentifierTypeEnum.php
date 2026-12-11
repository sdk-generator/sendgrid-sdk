<?php

declare(strict_types=1);

namespace SendGridSDK\Enums;

/**
 * Used by:
 * - IdentifierType
 */
enum IdentifierTypeEnum: string
{
    case ANONYMOUSID = 'ANONYMOUSID';
    case EMAIL = 'EMAIL';
    case EXTERNALID = 'EXTERNALID';
    case PHONENUMBERID = 'PHONENUMBERID';
}
