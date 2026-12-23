<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\SuppressionsErrorResponseErrorsItem;
use \TypedArray\TypedCollection;

final class SuppressionsErrorResponseErrors extends TypedCollection
{
    protected SuppressionsErrorResponseErrorsItem $type;
}
