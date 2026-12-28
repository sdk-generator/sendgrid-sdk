<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Clients\ByClientType\Stats\Get\Response200\Item\Stats;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\AdvancedStatsOpens;

final class Item extends DTO
{
    public AdvancedStatsOpens $metrics;

    public string $name;

    public string $type;
}
