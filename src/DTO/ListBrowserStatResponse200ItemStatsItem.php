<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ListBrowserStatResponse200ItemStatsItem extends DTO
{
    public AdvancedStatsClicks $metrics;

    public string $name;

    public string $type;
}
