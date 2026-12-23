<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetClientStatResponse200ItemStats;

final class GetClientStatResponse200Item extends DTO
{
    public string $date;

    public GetClientStatResponse200ItemStats $stats;
}
