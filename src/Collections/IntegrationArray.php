<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\Integration;
use \TypedArray\TypedCollection;

final class IntegrationArray extends TypedCollection
{
    protected Integration $type;
}
