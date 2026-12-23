<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\V3\User\Webhooks\Parse\Stats\Get\Response200\Item\Stats\Item;
use \TypedArray\TypedCollection;

final class ListParseStaticResponse200ItemStats extends TypedCollection
{
    protected Item $type;
}
