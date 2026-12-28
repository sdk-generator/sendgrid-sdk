<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\V3\Suppression\Bounces\Classifications\ByClassification\Get\Response200;

use \SendGridSDK\DTOs\V3\Suppression\Bounces\Classifications\ByClassification\Get\Response200\Result\Item;
use \TypedArray\TypedCollection;

final class Result extends TypedCollection
{
    protected Item $type;
}
