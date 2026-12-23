<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\AccountProvisioningErrorResponse;
use \TypedArray\TypedCollection;

final class GetAccountStateResponse400Errors extends TypedCollection
{
    protected AccountProvisioningErrorResponse $type;
}
