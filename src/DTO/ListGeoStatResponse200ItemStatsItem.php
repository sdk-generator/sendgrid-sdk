<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ListGeoStatResponse200ItemStatsItem extends DTO
{
    public AdvancedStatsClicksOpens $metrics;

    public string $name;

    public string $type;
}
