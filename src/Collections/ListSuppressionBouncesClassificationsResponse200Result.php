<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Suppression\Bounces\Classifications\Get\Response200\Result\Item;
use \TypedArray\TypedCollection;

final class ListSuppressionBouncesClassificationsResponse200Result extends TypedCollection
{
    protected Item $type;
}
