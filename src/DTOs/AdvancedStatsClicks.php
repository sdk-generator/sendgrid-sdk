<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class AdvancedStatsClicks extends DTO
{
    public int $clicks;

    public int $unique_clicks;
}
