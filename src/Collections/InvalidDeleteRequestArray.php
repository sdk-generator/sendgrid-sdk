<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\InvalidDeleteRequest;
use \TypedArray\TypedCollection;

final class InvalidDeleteRequestArray extends TypedCollection
{
    protected InvalidDeleteRequest $type;
}
