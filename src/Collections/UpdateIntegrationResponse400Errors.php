<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\InvalidRequest;
use \TypedArray\TypedCollection;

final class UpdateIntegrationResponse400Errors extends TypedCollection
{
    protected InvalidRequest $type;
}
