<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListClientStatResponse200ItemStatsItem;
use \TypedArray\TypedCollection;

final class ListClientStatResponse200ItemStats extends TypedCollection
{
    protected ListClientStatResponse200ItemStatsItem $type;
}
