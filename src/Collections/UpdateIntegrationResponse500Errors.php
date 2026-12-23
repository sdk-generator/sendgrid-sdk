<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\InternalError;
use \TypedArray\TypedCollection;

final class UpdateIntegrationResponse500Errors extends TypedCollection
{
    protected InternalError $type;
}
