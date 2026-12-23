<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\AccountProvisioningOfferingV1;
use \TypedArray\TypedCollection;

final class UpdateAccountOfferingBodyOfferings extends TypedCollection
{
    protected AccountProvisioningOfferingV1 $type;
}
