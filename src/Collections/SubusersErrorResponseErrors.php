<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\SubusersErrorResponseErrorsItem;
use \TypedArray\TypedCollection;

final class SubusersErrorResponseErrors extends TypedCollection
{
    protected SubusersErrorResponseErrorsItem $type;
}
