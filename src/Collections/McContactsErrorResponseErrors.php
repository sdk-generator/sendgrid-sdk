<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\McContactsErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class McContactsErrorResponseErrors extends TypedCollection
{
    protected Item $type;
}
