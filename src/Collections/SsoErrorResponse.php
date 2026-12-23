<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\SsoErrorResponse\Item;
use \TypedArray\TypedCollection;

final class SsoErrorResponse extends TypedCollection
{
    protected Item $type;
}
