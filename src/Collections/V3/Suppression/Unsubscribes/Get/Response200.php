<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\V3\Suppression\Unsubscribes\Get;

use \SendGridSDK\DTOs\V3\Suppression\Unsubscribes\Get\Response200\Item;
use \TypedArray\TypedCollection;

final class Response200 extends TypedCollection
{
    protected Item $type;
}
