<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListGeoStatResponse200ItemStats;

final class ListGeoStatResponse200Item extends DTO
{
    public string $date;

    public ListGeoStatResponse200ItemStats $stats;
}
