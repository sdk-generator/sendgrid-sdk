<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListGeoStatResponse200ItemStatsItem;
use \TypedArray\TypedCollection;

final class ListGeoStatResponse200ItemStats extends TypedCollection
{
    protected ListGeoStatResponse200ItemStatsItem $type;
}
