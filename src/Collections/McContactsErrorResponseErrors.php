<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\McContactsErrorResponseErrorsItem;
use \TypedArray\TypedCollection;

final class McContactsErrorResponseErrors extends TypedCollection
{
    protected McContactsErrorResponseErrorsItem $type;
}
