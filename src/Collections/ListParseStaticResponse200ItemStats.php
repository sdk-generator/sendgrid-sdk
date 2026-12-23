<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListParseStaticResponse200ItemStatsItem;
use \TypedArray\TypedCollection;

final class ListParseStaticResponse200ItemStats extends TypedCollection
{
    protected ListParseStaticResponse200ItemStatsItem $type;
}
