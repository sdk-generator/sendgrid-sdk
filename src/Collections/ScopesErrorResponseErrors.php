<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\ScopesErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class ScopesErrorResponseErrors extends TypedCollection
{
    protected Item $type;
}
