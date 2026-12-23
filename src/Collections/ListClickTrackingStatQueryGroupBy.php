<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\Enums\McStatsItems;
use \TypedArray\TypedCollection;

final class ListClickTrackingStatQueryGroupBy extends TypedCollection
{
    protected McStatsItems $type;
}
