<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class AdvancedStatsClicksOpens extends DTO
{
    public int $clicks;

    public int $opens;

    public int $unique_clicks;

    public int $unique_opens;
}
