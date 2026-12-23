<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\ListStatResponse200ItemStatsItem;
use \TypedArray\TypedCollection;

final class ListStatResponse200ItemStats extends TypedCollection
{
    protected ListStatResponse200ItemStatsItem $type;
}
