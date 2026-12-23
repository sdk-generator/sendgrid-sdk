<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Categories\Get\Response200\Item;
use \TypedArray\TypedCollection;

final class ListCategoryStatsResponse200 extends TypedCollection
{
    protected Item $type;
}
