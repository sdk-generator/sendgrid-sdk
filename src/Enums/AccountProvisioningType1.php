<?php
declare(strict_types=1);

namespace SendGridSDK\Enums;

enum AccountProvisioningType1: string
{
    case Addon = 'addon';
    case Package = 'package';
}
