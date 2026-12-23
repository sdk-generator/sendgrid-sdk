<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class GetClientStatResponse200ItemStatsItem extends DTO
{
    public AdvancedStatsOpens $metrics;

    public string $name;

    public string $type;
}
