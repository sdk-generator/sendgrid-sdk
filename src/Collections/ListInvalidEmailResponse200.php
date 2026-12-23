<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\InvalidEmail;
use \TypedArray\TypedCollection;

final class ListInvalidEmailResponse200 extends TypedCollection
{
    protected InvalidEmail $type;
}
