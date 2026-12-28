<?php
declare(strict_types=1);

namespace SendGridSDK\Collections\V3\Marketing\Stats\Automations\ById\Links\Get\Query;

use \SendGridSDK\Enums\McStatsItems;
use \TypedArray\TypedCollection;

final class GroupBy extends TypedCollection
{
    protected McStatsItems $type;
}
