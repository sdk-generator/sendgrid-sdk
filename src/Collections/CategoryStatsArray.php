<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\DTOs\CategoryStats;
use \TypedArray\TypedCollection;

final class CategoryStatsArray extends TypedCollection
{
    protected CategoryStats $type;
}
