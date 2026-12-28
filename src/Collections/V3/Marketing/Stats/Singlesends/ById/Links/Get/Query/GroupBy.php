<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\V3\Marketing\Stats\Singlesends\ById\Links\Get\Query;

use \SendGridSDK\Enums\McStatsItems2;
use \TypedArray\TypedCollection;

final class GroupBy extends TypedCollection
{
    protected McStatsItems2 $type;
}
