<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\InvalidEmail;
use \TypedArray\TypedCollection;

final class InvalidEmailArray extends TypedCollection
{
    protected InvalidEmail $type;
}
