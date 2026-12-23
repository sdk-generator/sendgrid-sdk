<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\AccountProvisioningOfferingV1;
use \TypedArray\TypedCollection;

final class CreateAccountBodyOfferings extends TypedCollection
{
    protected AccountProvisioningOfferingV1 $type;
}
