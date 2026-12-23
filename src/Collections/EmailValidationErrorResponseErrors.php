<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\EmailValidationErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class EmailValidationErrorResponseErrors extends TypedCollection
{
    protected Item $type;
}
