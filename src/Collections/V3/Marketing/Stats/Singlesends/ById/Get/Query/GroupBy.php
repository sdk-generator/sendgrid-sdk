<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\V3\Marketing\Stats\Singlesends\ById\Get\Query;

use \SendGridSDK\Enums\McStatsItems1;
use \TypedArray\TypedCollection;

final class GroupBy extends TypedCollection
{
    protected McStatsItems1 $type;
}
