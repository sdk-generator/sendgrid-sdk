<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class AdvancedStatsOpens extends DTO
{
    public int $opens;

    public int $unique_opens;
}
