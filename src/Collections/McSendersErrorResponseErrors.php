<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\McSendersErrorResponse\Errors\Item;
use \TypedArray\TypedCollection;

final class McSendersErrorResponseErrors extends TypedCollection
{
    protected Item $type;
}
