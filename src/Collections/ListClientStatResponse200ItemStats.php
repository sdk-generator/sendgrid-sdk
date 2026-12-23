<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Clients\Stats\Get\Response200\Item\Stats\Item;
use \TypedArray\TypedCollection;

final class ListClientStatResponse200ItemStats extends TypedCollection
{
    protected Item $type;
}
