<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\InternalError;
use \TypedArray\TypedCollection;

final class GetIntegrationsByUserResponse500Errors extends TypedCollection
{
    protected InternalError $type;
}
