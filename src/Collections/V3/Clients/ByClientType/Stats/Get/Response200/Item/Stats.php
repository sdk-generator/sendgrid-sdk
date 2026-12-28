<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\V3\Clients\ByClientType\Stats\Get\Response200\Item;

use \SendGridSDK\DTOs\V3\Clients\ByClientType\Stats\Get\Response200\Item\Stats\Item;
use \TypedArray\TypedCollection;

final class Stats extends TypedCollection
{
    protected Item $type;
}
