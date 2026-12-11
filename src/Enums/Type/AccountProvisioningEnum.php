<?php

declare(strict_types=1);

namespace SendGridSDK\Enums\Type;

/**
 * Used by:
 * - AccountProvisioningType
 * - AccountProvisioningType1
 */
enum AccountProvisioningEnum: string
{
    case Addon = 'addon';
    case Package = 'package';
}
