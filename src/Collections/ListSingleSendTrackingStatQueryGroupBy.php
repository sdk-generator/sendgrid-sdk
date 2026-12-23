<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\Enums\McStatsItems2;
use \TypedArray\TypedCollection;

final class ListSingleSendTrackingStatQueryGroupBy extends TypedCollection
{
    protected McStatsItems2 $type;
}
