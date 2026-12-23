<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Browsers\Stats\Get\Response200\Item\Stats;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\AdvancedStatsClicks;

final class Item extends DTO
{
    public AdvancedStatsClicks $metrics;

    public string $name;

    public string $type;
}
