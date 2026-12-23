<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\Suppression\Bounces\Classifications\ByClassification\Get\Response200\Result\Item\Stats\Item;
use \TypedArray\TypedCollection;

final class GetSuppressionBouncesClassificationsResponse200ResultItemStats extends TypedCollection
{
    protected Item $type;
}
