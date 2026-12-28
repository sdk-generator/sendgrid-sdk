<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\EmailValidationErrorResponse;

use \SendGridSDK\DTOs\EmailValidationErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class Errors extends TypedCollection
{
    protected Item $type;
}
