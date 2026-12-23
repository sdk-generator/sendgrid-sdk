<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\SinglesendsLinkStatsResponseResultsItem;
use \TypedArray\TypedCollection;

final class SinglesendsLinkStatsResponseResults extends TypedCollection
{
    protected SinglesendsLinkStatsResponseResultsItem $type;
}
