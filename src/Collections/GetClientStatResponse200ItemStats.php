<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\GetClientStatResponse200ItemStatsItem;
use \TypedArray\TypedCollection;

final class GetClientStatResponse200ItemStats extends TypedCollection
{
    protected GetClientStatResponse200ItemStatsItem $type;
}
