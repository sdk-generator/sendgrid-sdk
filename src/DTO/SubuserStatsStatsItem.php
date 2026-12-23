<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class SubuserStatsStatsItem extends DTO
{
    public string $first_name;

    public string $last_name;

    public SubuserStatsStatsItemMetrics $metrics;

    public string $name;

    public string $type;
}
