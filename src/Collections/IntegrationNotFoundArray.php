<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\IntegrationNotFound;
use \TypedArray\TypedCollection;

final class IntegrationNotFoundArray extends TypedCollection
{
    protected IntegrationNotFound $type;
}
