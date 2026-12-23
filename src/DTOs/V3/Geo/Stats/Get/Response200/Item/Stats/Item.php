<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Geo\Stats\Get\Response200\Item\Stats;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\AdvancedStatsClicksOpens;

final class Item extends DTO
{
    public AdvancedStatsClicksOpens $metrics;

    public string $name;

    public string $type;
}
