<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTO\CategoryStatsStatsItem;
use \TypedArray\TypedCollection;

final class CategoryStatsStats extends TypedCollection
{
    protected CategoryStatsStatsItem $type;
}
