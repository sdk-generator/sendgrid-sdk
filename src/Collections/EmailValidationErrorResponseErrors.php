<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\EmailValidationErrorResponseErrorsItem;
use \TypedArray\TypedCollection;

final class EmailValidationErrorResponseErrors extends TypedCollection
{
    protected EmailValidationErrorResponseErrorsItem $type;
}
