<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\IpsErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class IpsErrorResponseErrors extends TypedCollection
{
    protected Item $type;
}
