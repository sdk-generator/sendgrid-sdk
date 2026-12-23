<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListDeviceStatResponse200ItemStatsItem;
use \TypedArray\TypedCollection;

final class ListDeviceStatResponse200ItemStats extends TypedCollection
{
    protected ListDeviceStatResponse200ItemStatsItem $type;
}
