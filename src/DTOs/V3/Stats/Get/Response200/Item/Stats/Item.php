<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Stats\Get\Response200\Item\Stats;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\StatsAdvancedGlobalStats;

final class Item extends DTO
{
    public StatsAdvancedGlobalStats $metrics;
}
