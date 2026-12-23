<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Suppression\Unsubscribes\Get\Response200\Item;
use \TypedArray\TypedCollection;

final class ListGlobalSuppressionResponse200 extends TypedCollection
{
    protected Item $type;
}
