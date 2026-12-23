<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\UserErrorResponseErrorsItem;
use \TypedArray\TypedCollection;

final class UserErrorResponseErrors extends TypedCollection
{
    protected UserErrorResponseErrorsItem $type;
}
