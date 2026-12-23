<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\McTestErrorResponseErrorsItem;
use \TypedArray\TypedCollection;

final class McTestErrorResponseErrors extends TypedCollection
{
    protected McTestErrorResponseErrorsItem $type;
}
