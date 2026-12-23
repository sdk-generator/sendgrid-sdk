<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\IpsErrorResponseErrorsItem;
use \TypedArray\TypedCollection;

final class IpsErrorResponseErrors extends TypedCollection
{
    protected IpsErrorResponseErrorsItem $type;
}
