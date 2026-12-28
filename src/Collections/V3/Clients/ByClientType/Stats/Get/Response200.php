<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\V3\Clients\ByClientType\Stats\Get;

use \SendGridSDK\DTOs\V3\Clients\ByClientType\Stats\Get\Response200\Item;
use \TypedArray\TypedCollection;

final class Response200 extends TypedCollection
{
    protected Item $type;
}
