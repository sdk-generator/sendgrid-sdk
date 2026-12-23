<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListBrowserStatResponse200ItemStatsItem;
use \TypedArray\TypedCollection;

final class ListBrowserStatResponse200ItemStats extends TypedCollection
{
    protected ListBrowserStatResponse200ItemStatsItem $type;
}
