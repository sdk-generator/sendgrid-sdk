<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListDeviceStatResponse200ItemStats;

final class ListDeviceStatResponse200Item extends DTO
{
    public string $date;

    public ListDeviceStatResponse200ItemStats $stats;
}
