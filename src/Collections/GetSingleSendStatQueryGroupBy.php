<?php
declare(strict_types=1);

namespace SendGridSDK\Collections;

use \SendGridSDK\Enums\McStatsItems1;
use \TypedArray\TypedCollection;

final class GetSingleSendStatQueryGroupBy extends TypedCollection
{
    protected McStatsItems1 $type;
}
