<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Devices\Stats\Get\Response200;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListDeviceStatResponse200ItemStats;

final class Item extends DTO
{
    public string $date;

    public ListDeviceStatResponse200ItemStats $stats;
}
