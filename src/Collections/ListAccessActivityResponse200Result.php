<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\AccessSettings\Activity\Get\Response200\Result\Item;
use \TypedArray\TypedCollection;

final class ListAccessActivityResponse200Result extends TypedCollection
{
    protected Item $type;
}
