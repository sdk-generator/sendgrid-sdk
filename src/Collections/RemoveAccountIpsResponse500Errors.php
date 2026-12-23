<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\IpProvisioningErrorResponse;
use \TypedArray\TypedCollection;

final class RemoveAccountIpsResponse500Errors extends TypedCollection
{
    protected IpProvisioningErrorResponse $type;
}
